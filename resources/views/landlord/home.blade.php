@extends('layouts.landlord')

@section('title', 'Khám phá phòng trọ | NhaTroTot Studio')
@section('page-heading', 'Khám phá thị trường')

@section('content')
<div class="container-fluid px-0">
    <!-- Hero Banner -->
    <div class="card border-0 rounded-4 shadow-sm mb-4 overflow-hidden" style="background: linear-gradient(135deg, #002333 0%, #159a9c 100%); color: #ffffff;">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center justify-content-between g-4">
                <div class="col-lg-8">
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                        <i class="bi bi-compass me-1"></i> KHÔNG GIAN THỊ TRƯỜNG PHÒNG TRỌ
                    </span>
                    <h1 class="h2 fw-bold text-white mb-2">Khám phá phòng trọ đang hoạt động</h1>
                    <p class="text-white text-opacity-80 mb-0" style="max-width: 620px; font-size: 0.95rem;">
                        Tham khảo các phòng trọ đã được duyệt và đang hiển thị trực tuyến trên nền tảng NhaTroTot để nắm bắt giá cả và nhu cầu thị trường.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-dark shadow-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Xem trang chủ khách
                    </a>
                    <a href="{{ route('landlord.posts.create') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-bold shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> Đăng tin mới
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-houses me-2 text-teal" style="color: #159a9c;"></i>Phòng đang còn trống trên hệ thống
            </h2>
            <p class="text-muted small mb-0">Các tin đăng đã kiểm duyệt và mở cho khách thuê liên hệ.</p>
        </div>
        <a href="{{ route('landlord.posts.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold" style="font-size: 0.88rem;">
            <i class="bi bi-collection me-1"></i> Quản lý tin của tôi
        </a>
    </div>

    <!-- Rooms Grid -->
    <div class="row g-4">
        @forelse($rooms as $room)
            <div class="col-md-6 col-xl-4">
                <article class="post-grid-card position-relative" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; height: 100%; display: flex; flex-direction: column; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s;">
                    <!-- Ảnh đại diện phòng trọ (KHÓA CHẶT KÍCH THƯỚC) -->
                    <div class="post-grid-image-wrap position-relative" style="height: 200px; max-height: 200px; width: 100%; overflow: hidden; background: #f1f5f9;">
                        @if ($room->image_path)
                            <img src="{{ asset('storage/'.$room->image_path) }}" 
                                 alt="{{ $room->title }}" 
                                 style="width: 100%; height: 200px; max-height: 200px; object-fit: cover; display: block;">
                        @else
                            <div style="width: 100%; height: 200px; display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #94a3b8; font-size: 2.5rem;">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif

                        <!-- Badge Loại tin / VIP -->
                        <div class="position-absolute top-0 start-0 m-2">
                            @if(method_exists($room, 'isVip') && $room->isVip())
                                {!! $room->vip_badge !!}
                            @else
                                <span class="badge bg-dark bg-opacity-75 text-white rounded-pill px-2 py-1" style="font-size: 0.7rem; backdrop-filter: blur(4px);">
                                    Tin thường
                                </span>
                            @endif
                        </div>

                        <!-- Badge Trạng thái -->
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-success rounded-pill px-2 py-1 shadow-sm" style="font-size: 0.72rem;">
                                Còn phòng
                            </span>
                        </div>
                    </div>

                    <!-- Nội dung tóm tắt -->
                    <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                        <div class="mb-2">
                            <span class="badge bg-light text-secondary border rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                <i class="bi bi-tag me-1"></i>{{ $room->category->name ?? 'Phòng trọ' }}
                            </span>
                        </div>

                        <h3 class="h6 fw-bold text-dark text-truncate-2 mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 2.8rem; line-height: 1.4;">
                            {{ $room->title }}
                        </h3>

                        <p class="text-muted small mb-3 text-truncate" title="{{ $room->address }}">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $room->address }}
                        </p>

                        <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Giá thuê</small>
                                <span class="fw-bold text-danger" style="font-size: 1.15rem;">
                                    {{ number_format((float) $room->price, 0, ',', '.') }}<small class="text-muted fw-normal" style="font-size: 0.75rem;"> đ/tháng</small>
                                </span>
                            </div>
                            <a href="{{ route('room.show', $room) }}" target="_blank" class="btn btn-outline-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.82rem; border-color: #159a9c; color: #159a9c;">
                                Xem chi tiết <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 rounded-4 shadow-sm p-5 text-center text-muted bg-white">
                    <i class="bi bi-houses fs-1 text-muted mb-2"></i>
                    <h4 class="h6 fw-bold text-dark">Chưa có phòng trống nào</h4>
                    <p class="small text-muted mb-0">Các phòng sau khi được duyệt sẽ hiển thị tại đây.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
