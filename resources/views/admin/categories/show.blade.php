@extends('admin.layouts.app')

@section('content')

@section('title', 'Chi tiết danh mục sản phẩm')

<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Chi tiết danh mục</h4>
            <h6>Thông tin chi tiết của danh mục</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                {{-- XÓA class table-striped --}}
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 20%;">ID</th>
                            <td>{{ $category->id }}</td>
                        </tr>
                        <tr>
                            <th>Tên danh mục</th>
                            <td>{{ $category->name }}</td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td>{{ $category->slug }}</td>
                        </tr>
                        <tr>
                            <th>Danh mục cha</th>
                            <td>{{ $category->parent ? $category->parent->name : 'Không có' }}</td>
                        </tr>
                        <tr>
                            <th>Icon</th>
                            <td>
                                @if($category->icon)
                                    <img src="{{ $category->icon_url }}" alt="{{ $category->name }}"
                                         class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                                @else
                                    <span class="text-muted">Không có icon</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Thứ tự</th>
                            <td>{{ $category->ordinal }}</td>
                        </tr>
                        <tr>
                            <th>Trạng thái</th>
                            <td>
                                @if($category->is_active)
                                <span class="badges bg-lightgreen">Hiển thị</span>
                                @else
                                <span class="badges bg-lightyellow">Ẩn</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Ngày tạo</th>
                            <td>{{ $category->created_at->format('d-m-Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Ngày cập nhật</th>
                            <td>{{ $category->updated_at->format('d-m-Y H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-3">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-cancel">Quay lại danh sách</a>
            </div>
        </div>
    </div>
</div>
@endsection
