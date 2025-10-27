@extends('admin.layouts.app')

@section('content')
<div class="content">

    <div class="page-header">
        <div class="page-title">
            <h4>Danh sách thuộc tính</h4>
            <h6>Xem, tìm kiếm và quản lý thuộc tính sản phẩm</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('admin.attributes.create') }}" class="btn btn-added">
                <img src="{{ asset('assets/admin/img/icons/plus.svg') }}" class="me-2" alt="img"> Thêm thuộc tính
            </a>
        </div>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Thanh công cụ --}}
    <div class="card">
        <div class="card-body">
            <div class="table-top">
                <div class="search-set">
                    <div class="search-input">
                        <a class="btn btn-searchset"><img src="{{ asset('assets/admin/img/icons/search-white.svg') }}" alt="img"></a>
                    </div>
                </div>
                <div class="wordset">
                    <ul>
                        <li><a data-bs-toggle="tooltip" title="PDF"><img src="{{ asset('assets/admin/img/icons/pdf.svg') }}" alt="img"></a></li>
                        <li><a data-bs-toggle="tooltip" title="Excel"><img src="{{ asset('assets/admin/img/icons/excel.svg') }}" alt="img"></a></li>
                        <li><a data-bs-toggle="tooltip" title="In"><img src="{{ asset('assets/admin/img/icons/printer.svg') }}" alt="img"></a></li>
                    </ul>
                </div>
            </div>

            {{-- Danh sách thuộc tính --}}
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Tên thuộc tính</th>
                            <th>Slug</th>
                            <th>Biến thể</th>
                            <th>Hiển thị</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attributes as $attr)
                            <tr>

                                <td>{{ $attr->name }}</td>
                                <td>{{ $attr->slug }}</td>
                                <td class="text-center">
                                    {!! $attr->is_variant ? '<span class="badge bg-success">✔</span>' : '<span class="badge bg-secondary">✘</span>' !!}
                                </td>
                                <td class="text-center">
                                    {!! $attr->is_active ? '<span class="badge bg-success">✔</span>' : '<span class="badge bg-secondary">✘</span>' !!}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.attributes.edit', $attr) }}" class="me-3">
                                        <img src="{{ asset('assets/admin/img/icons/edit.svg') }}" alt="Sửa">
                                    </a>

                                     <button type="button"
                                    class="confirm-text btn btn-link p-0"
                                    data-url="{{ route('admin.attributes.destroy', $attr) }}"
                                    data-id="{{ $attr->id }}">
                                    <img src="{{ asset('assets/admin/img/icons/delete.svg') }}" alt="Xóa">
                                </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center"><em>Chưa có thuộc tính nào.</em></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
