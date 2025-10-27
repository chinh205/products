@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Danh sách sản phẩm</h4>
            <h6>Xem/Tìm kiếm sản phẩm</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('admin.products.create') }}" class="btn btn-added">
                <img src="{{ asset('assets/admin/img/icons/plus.svg') }}" class="me-2" alt="img"> Thêm sản phẩm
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
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="pdf"><img src="{{ asset('assets/admin/img/icons/pdf.svg') }}" alt="img"></a></li>
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="excel"><img src="{{ asset('assets/admin/img/icons/excel.svg') }}" alt="img"></a></li>
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="print"><img src="{{ asset('assets/admin/img/icons/printer.svg') }}" alt="img"></a></li>
                    </ul>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá gốc</th>
                            <th>Giá sale</th>
                            <th>Sale</th>
                            <th>Nổi bật</th>
                            <th>Xu hướng</th>
                            <th>Hiển thị</th>
                            <th>Views</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <a class="product-img">
                                    @if($product->thumbnail)
                                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="product">
                                    @else
                                    <img src="{{ asset('assets/admin/img/product/no-image.png') }}" alt="product">
                                    @endif
                                </a>
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                            <td>
                                @if($product->is_sale)
                                {{ number_format($product->sale_price, 0, ',', '.') }} đ
                                @else
                                -
                                @endif
                            </td>
                            <td>
                                {!! $product->is_sale ? '<span class="badge bg-success">✔</span>' : '<span class="badge bg-secondary">-</span>' !!}
                            </td>
                            <td>
                                {!! $product->is_featured ? '<span class="badge bg-info">✔</span>' : '<span class="badge bg-secondary">-</span>' !!}
                            </td>
                            <td>
                                {!! $product->is_trending ? '<span class="badge bg-warning">✔</span>' : '<span class="badge bg-secondary">-</span>' !!}
                            </td>
                            <td>
                                {!! $product->is_active ? '<span class="badge bg-success">Hiển thị</span>' : '<span class="badge bg-danger">Ẩn</span>' !!}
                            </td>
                            <td>{{ $product->views }}</td>
                            <td>{{ $product->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center" style="gap: 10px;">
                                    {{-- Xem chi tiết --}}
                                    <a href="{{ route('admin.products.show', $product->id) }}">
                                        <img src="{{ asset('assets/admin/img/icons/eye.svg') }}" alt="img" title="Xem chi tiết">
                                    </a>

                                    {{-- Sửa --}}
                                    <a href="{{ route('admin.products.edit', $product->id) }}">
                                        <img src="{{ asset('assets/admin/img/icons/edit.svg') }}" alt="img" title="Chỉnh sửa">
                                    </a>

                                    {{-- Xóa --}}
                                    <button type="button"
                                        class="confirm-text btn btn-link p-0"
                                        data-url="{{ route('admin.products.destroy', $product->id) }}"
                                        data-id="{{ $product->id }}">
                                        <img src="{{ asset('assets/admin/img/icons/delete.svg') }}" alt="Xóa">
                                    </button>
                                </div>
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
