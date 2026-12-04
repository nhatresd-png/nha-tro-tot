@extends('layouts.admin')

@section('title', $post->exists ? 'Sửa phòng trọ' : 'Thêm phòng trọ')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">{{ $post->exists ? 'Sửa phòng trọ' : 'Thêm phòng trọ mới' }}</h3>
    <form action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="card card-body">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Tiêu đề</label><input name="title" value="{{ old('title', $post->title) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Danh mục</label><select name="category_id" class="form-select"><option value="">Chọn danh mục</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="col-md-8"><label class="form-label">Địa chỉ</label><input name="address" value="{{ old('address', $post->address) }}" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Giá/tháng</label><input type="number" min="0" name="price" value="{{ old('price', $post->price) }}" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Diện tích m²</label><input type="number" min="0" step="0.01" name="area" value="{{ old('area', $post->area) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Chỉ dẫn nhận diện / hẻm</label><input name="landmark_note" value="{{ old('landmark_note', $post->landmark_note) }}" class="form-control" placeholder="Chỉ dẫn hẻm..."></div>
            <div class="col-md-6"><label class="form-label">Quyền riêng tư vị trí</label><select name="location_privacy" class="form-select"><option value="exact" @selected(old('location_privacy', $post->location_privacy) === 'exact')>Chính xác 100%</option><option value="approximate" @selected(old('location_privacy', $post->location_privacy) === 'approximate')>Bảo vệ riêng tư (~250m)</option></select></div>
            <div class="col-12"><label class="form-label">Mô tả</label><textarea name="description" rows="5" class="form-control">{{ old('description', $post->description) }}</textarea></div>
            <div class="col-md-6"><label class="form-label">Ảnh phòng</label><input type="file" name="image" accept="image/*" class="form-control">@if ($post->image_path)<img src="{{ asset('storage/'.$post->image_path) }}" class="mt-2 rounded" width="120">@endif</div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Lưu phòng trọ</button> <a href="{{ route('admin.posts.index') }}" class="btn btn-light">Hủy</a></div>
    </form>
</div>
@endsection
