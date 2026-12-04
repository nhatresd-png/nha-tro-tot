<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\RoomPost;
use App\Models\User;
use App\Services\MessageModerationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Lấy danh sách hội thoại của người dùng hiện tại
     */
    public function getConversations(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['conversations' => []], 401);
        }

        $conversations = Conversation::with(['tenant', 'landlord', 'roomPost', 'messages' => function ($q) {
                $q->latest()->take(1);
            }])
            ->where(function ($q) use ($user) {
                $q->where('tenant_id', $user->id)
                  ->orWhere('landlord_id', $user->id);
            })
            ->orderBy('last_message_at', 'desc')
            ->get()
            ->map(function ($c) use ($user) {
                $otherUser = ($c->tenant_id === $user->id) ? $c->landlord : $c->tenant;
                $lastMsg = $c->messages->first();

                return [
                    'id' => $c->id,
                    'other_user_id' => $otherUser->id ?? null,
                    'name' => $otherUser->name ?? 'Người dùng',
                    'role' => ($otherUser && $otherUser->is_admin) ? 'Admin' : (($c->landlord_id === $otherUser?->id) ? 'Chủ trọ' : 'Người thuê'),
                    'room' => $c->roomPost->title ?? 'Trao đổi phòng trọ',
                    'room_id' => $c->room_post_id,
                    'last_message' => $lastMsg ? $lastMsg->filtered_content : 'Chưa có tin nhắn',
                    'time' => $c->last_message_at ? $c->last_message_at->diffForHumans() : '',
                    'unread' => 0,
                ];
            });

        return response()->json(['conversations' => $conversations]);
    }

    /**
     * Lấy danh sách tin nhắn của một cuộc hội thoại
     */
    public function getMessages(Conversation $conversation): JsonResponse
    {
        $user = Auth::user();
        if (!$user || ($conversation->tenant_id !== $user->id && $conversation->landlord_id !== $user->id && !$user->is_admin)) {
            return response()->json(['error' => 'Không có quyền truy cập.'], 403);
        }

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($m) use ($user) {
                return [
                    'id' => $m->id,
                    'sender_id' => $m->sender_id,
                    'is_me' => $m->sender_id === $user->id,
                    'is_system_warning' => (bool) $m->is_system_warning,
                    'has_violation' => (bool) $m->has_violation,
                    'text' => $m->filtered_content,
                    'time' => $m->created_at->format('H:i'),
                ];
            });

        return response()->json(['messages' => $messages]);
    }

    /**
     * Bắt đầu hoặc lấy cuộc hội thoại theo bài đăng
     */
    public function startWithPost(RoomPost $post): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Vui lòng đăng nhập.'], 401);
        }

        if ($user->id === $post->user_id) {
            return response()->json(['error' => 'Bạn không thể tự nhắn tin cho chính mình.'], 422);
        }

        $conversation = Conversation::firstOrCreate(
            [
                'tenant_id' => $user->id,
                'landlord_id' => $post->user_id,
                'room_post_id' => $post->id,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        return response()->json(['conversation_id' => $conversation->id]);
    }

    /**
     * Gửi tin nhắn có kiểm duyệt tự động thời gian thực (Real-time Content Moderation)
     */
    public function sendMessage(Request $request, MessageModerationService $modService): JsonResponse
    {
        $request->validate([
            'conversation_id' => ['required', 'exists:conversations,id'],
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();
        $conversation = Conversation::findOrFail($request->integer('conversation_id'));

        if ($conversation->tenant_id !== $user->id && $conversation->landlord_id !== $user->id) {
            return response()->json(['error' => 'Không có quyền gửi tin nhắn.'], 403);
        }

        $rawContent = $request->string('content')->toString();

        // 1. Quét vi phạm chống kéo khách ngoài nền tảng (Off-platform Prevention)
        $modResult = $modService->inspectAndFilter($rawContent, $user);

        // 2. Lưu tin nhắn của người dùng (nội dung đã được che mờ nếu vi phạm)
        $userMsg = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'original_content' => $modResult['original'],
            'filtered_content' => $modResult['filtered'],
            'has_violation' => $modResult['has_violation'],
            'violation_types' => $modResult['has_violation'] ? array_column($modResult['violations'], 'type') : null,
            'is_system_warning' => false,
        ]);

        // 3. Ghi vết Audit Trail nếu có vi phạm
        if ($modResult['has_violation']) {
            $modService->logAudit($userMsg, $modResult['violations'], $user);
        }

        // 4. Nếu có vi phạm, chèn tin nhắn cảnh báo bảo mật thời gian thực
        $warningMsg = null;
        if ($modResult['warning_message']) {
            // Dùng tài khoản admin hoặc chính người gửi với cờ is_system_warning = true
            $warningMsg = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'original_content' => $modResult['warning_message'],
                'filtered_content' => $modResult['warning_message'],
                'has_violation' => false,
                'is_system_warning' => true,
            ]);
        }

        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $userMsg->id,
                'text' => $userMsg->filtered_content,
                'is_me' => true,
                'time' => $userMsg->created_at->format('H:i'),
                'has_violation' => $userMsg->has_violation,
            ],
            'warning' => $warningMsg ? [
                'id' => $warningMsg->id,
                'text' => $warningMsg->filtered_content,
                'is_me' => false,
                'time' => $warningMsg->created_at->format('H:i'),
                'is_system_warning' => true,
            ] : null,
        ]);
    }
}