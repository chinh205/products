@extends('admin.layouts.app')

@section('title', 'Chi tiết sản phẩm')

@section('content')
<div class="content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div class="page-title">
            <h4><i class="fa fa-info-circle me-2"></i>Chi tiết sản phẩm</h4>
            <h6>Thông tin chi tiết của sản phẩm</h6>
        </div>
    </div>

    {{-- Thông tin sản phẩm --}}
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">Thông tin cơ bản</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered rounded shadow-sm">
                <tbody>
                    <tr>
                        <th style="width: 20%;">ID</th>
                        <td>{{ $product->id }}</td>
                    </tr>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <td>{{ $product->name }}</td>
                    </tr>
                    <tr>
                        <th>Slug</th>
                        <td>{{ $product->slug }}</td>
                    </tr>
                    <tr>
                        <th>SKU</th>
                        <td>{{ $product->sku }}</td>
                    </tr>
                    <tr>
                        <th>Loại sản phẩm</th>
                        <td>{{ $product->type == 'simple' ? 'Sản phẩm đơn' : 'Sản phẩm biến thể' }}</td>
                    </tr>
                    <tr>
                        <th>Thương hiệu</th>
                        <td>{{ $product->brand->name ?? 'Không có' }}</td>
                    </tr>
                    <tr>
                        <th>Số lượt xem</th>
                        <td>{{ $product->views }}</td>
                    </tr>
                    <tr>
                        <th>Trạng thái</th>
                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success">Hiển thị</span>
                            @else
                                <span class="badge bg-warning text-dark">Ẩn</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Sản phẩm sale</th>
                        <td>{{ $product->is_sale ? 'Đang sale' : 'Không sale' }}</td>
                    </tr>
                    <tr>
                        <th>Sản phẩm nổi bật</th>
                        <td>{{ $product->is_featured ? 'Có' : 'Không' }}</td>
                    </tr>
                    <tr>
                        <th>Sản phẩm xu hướng</th>
                        <td>{{ $product->is_trending ? 'Có' : 'Không' }}</td>
                    </tr>
                    <tr>
                        <th>Giá gốc</th>
                        <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                    </tr>
                    <tr>
                        <th>Giá sale</th>
                        <td>{{ $product->is_sale ? number_format($product->sale_price, 0, ',', '.') . ' đ' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Thời gian bắt đầu sale</th>
                        <td>{{ $product->sale_price_start_at ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Thời gian kết thúc sale</th>
                        <td>{{ $product->sale_price_end_at ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Ngày tạo</th>
                        <td>{{ $product->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Ngày cập nhật</th>
                        <td>{{ $product->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ảnh đại diện --}}
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">Ảnh đại diện</h4>
        </div>
        <div class="card-body text-center">
            @if($product->thumbnail)
                <img src="{{ asset('storage/' . $product->thumbnail) }}" width="200" class="img-thumbnail">
            @else
                <p><em>Không có ảnh đại diện.</em></p>
            @endif
        </div>
    </div>

    {{-- Ảnh chi tiết --}}
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">Ảnh chi tiết</h4>
        </div>
        <div class="card-body">
            @if($product->galleries && $product->galleries->count())
                <div class="d-flex flex-wrap gap-2">
                    @foreach($product->galleries as $gallery)
                        <img src="{{ asset('storage/' . $gallery->image) }}" width="120" class="img-thumbnail">
                    @endforeach
                </div>
            @else
                <p><em>Không có ảnh chi tiết.</em></p>
            @endif
        </div>
    </div>

    {{-- Mô tả --}}
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">Mô tả sản phẩm</h4>
        </div>
        <div class="card-body">
            <h6 class="mb-2">Mô tả ngắn</h6>
            <p>{{ $product->short_description }}</p>
            <h6 class="mb-2">Mô tả chi tiết</h6>
            <p>{{ $product->description }}</p>
        </div>
    </div>

    {{-- Danh sách biến thể --}}
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">Danh sách biến thể</h4>
        </div>
        <div class="card-body">
            @if($product->variants->count())
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Ảnh</th>
                                <th>SKU</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Màu</th>
                                <th>Size</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->variants as $variant)
                                <tr>
                                    <td>
                                        @if($variant->thumbnail)
                                            <img src="{{ asset('storage/' . $variant->thumbnail) }}" width="80" class="img-thumbnail">
                                        @endif
                                    </td>
                                    <td>{{ $variant->sku }}</td>
                                    <td>{{ number_format($variant->price, 0, ',', '.') }} đ</td>
                                    <td>{{ $variant->stock }}</td>
                                    <td>{{ optional($variant->color)->value ?? '-' }}</td>
                                    <td>{{ optional($variant->size)->value ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p><em>Không có biến thể nào.</em></p>
            @endif
        </div>
    </div>

    <div class="text-end mt-4">
        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary me-2">
            <i class="fa fa-edit me-1"></i> Chỉnh sửa
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>
</div>
@endsection
