@extends('layouts.admin')

@section('title', 'Sửa danh mục')

@section('content')
<div class="container-fluid"><h3 class="fw-bold mb-4">Sửa danh mục</h3><form action="{{ route('admin.categories.update', $category) }}" method="POST" class="card card-body" style="max-width: 600px">@csrf @method('PUT')<label class="form-label">Tên danh mục</label><input name="name" value="{{ old('name', $category->name) }}" class="form-control mb-3" required><select name="is_active" class="form-select mb-3"><option value="1" @selected($category->is_active)>Hiển thị</option><option value="0" @selected(! $category->is_active)>Ẩn</option></select><div><button class="btn btn-primary">Lưu thay đổi</button> <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Hủy</a></div></form></div>
@endsection
