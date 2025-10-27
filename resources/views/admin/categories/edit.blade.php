@extends('admin.layouts.app')

@section('title', 'Sửa danh mục sản phẩm')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Sửa danh mục sản phẩm</h4>
            <h6>Chỉnh sửa danh mục sản phẩm hiện có</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Tên danh mục --}}
                    <div class="col-lg-6 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Tên danh mục *</label>
                            <input type="text" name="name" class="form-control" required value="{{ $category->name }}">
                        </div>
                    </div>

                    {{-- Danh mục cha --}}
                    <div class="col-lg-6 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Danh mục cha</label>
                            <select name="parent_id" class="form-control">
                                <option value="">-- Không có --</option>
                                @foreach ($parentCategories as $parent)
                                    <option value="{{ $parent->id }}" {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Icon --}}
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Icon</label>
                            <input type="text" name="icon" class="form-control" value="{{ $category->icon }}">
                        </div>
                    </div>

                    {{-- Thứ tự --}}
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Thứ tự hiển thị *</label>
                            <input type="number" name="ordinal" class="form-control" required value="{{ $category->ordinal }}">
                        </div>
                    </div>

                    {{-- Trạng thái --}}
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Trạng thái *</label>
                            <select name="is_active" class="form-control" required>
                                <option value="1" {{ $category->is_active ? 'selected' : '' }}>Hiển thị</option>
                                <option value="0" {{ !$category->is_active ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                    </div>

                    {{-- Nút submit --}}
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-submit me-2">Cập nhật</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-cancel">Hủy</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
