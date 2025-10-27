@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Danh Sách Thương Hiệu</h4>
            <h6>Quản lý thương hiệu</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('admin.brands.create') }}" class="btn btn-added">
                <img src="{{ asset('assets/admin/img/icons/plus.svg') }}" alt="img" class="me-2">Thêm Thương Hiệu
            </a>
        </div>
    </div>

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
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất PDF"><img src="{{ asset('assets/admin/img/icons/pdf.svg') }}" alt="img"></a></li>
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất Excel"><img src="{{ asset('assets/admin/img/icons/excel.svg') }}" alt="img"></a></li>
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="In danh sách"><img src="{{ asset('assets/admin/img/icons/printer.svg') }}" alt="img"></a></li>
                    </ul>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Logo</th>
                            <th>Tên</th>
                            <th>Slug</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Ngày cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($brands as $brand)
                        <tr>
                            <td>{{ $brand->id }}</td>
                            <td>
                                @if($brand->logo)
                                <img src="{{ asset('storage/' . $brand->logo) }}" alt="Logo" width="50" height="50" style="object-fit: cover;">
                                @else
                                <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td>{{ $brand->name }}</td>
                            <td>{{ $brand->slug }}</td>
                            <td>
                                <form action="{{ route('admin.brands.toggleActive', $brand->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="status-toggle d-flex justify-content-between align-items-center">
                                        <input type="checkbox" id="brand{{ $brand->id }}" class="check" name="is_active" onchange="this.form.submit()" {{ $brand->is_active ? 'checked' : '' }}>
                                        <label for="brand{{ $brand->id }}" class="checktoggle"></label>
                                    </div>
                                </form>
                            </td>
                            <td>{{ $brand->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($brand->updated_at->ne($brand->created_at))
                                {{ $brand->updated_at->format('d/m/Y H:i') }}
                                @else
                                <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.brands.edit', $brand->id) }}" class="me-3">
                                    <img src="{{ asset('assets/admin/img/icons/edit.svg') }}" alt="img">
                                </a>
                                <button type="button"
                                    class="confirm-text btn btn-link p-0"
                                    data-url="{{ route('admin.brands.destroy', $brand->id) }}"
                                    data-id="{{ $brand->id }}">
                                    <img src="{{ asset('assets/admin/img/icons/delete.svg') }}" alt="Xóa">
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
