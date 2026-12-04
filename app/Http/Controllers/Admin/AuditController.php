<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageAudit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->string('type')->toString();

        $audits = MessageAudit::with(['user', 'message.conversation.roomPost'])
            ->when($type, fn ($q) => $q->where('violation_type', $type))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all' => MessageAudit::count(),
            'phone_leak' => MessageAudit::where('violation_type', 'phone_leak')->count(),
            'social_app_leak' => MessageAudit::where('violation_type', 'social_app_leak')->count(),
            'banking_leak' => MessageAudit::where('violation_type', 'banking_leak')->count(),
            'url_leak' => MessageAudit::where('violation_type', 'url_leak')->count(),
        ];

        return view('admin.audit.index', [
            'audits' => $audits,
            'counts' => $counts,
            'currentType' => $type,
        ]);
    }
}