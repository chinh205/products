@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Cập nhật sản phẩm</h4>
            <h6>Chỉnh sửa thông tin sản phẩm</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- Hiển thị lỗi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Tên sản phẩm --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Tên sản phẩm</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                        </div>
                    </div>

                    {{-- Slug --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug) }}">
                        </div>
                    </div>

                    {{-- SKU --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>SKU</label>
                            <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
                        </div>
                    </div>

                    {{-- Loại sản phẩm --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Loại sản phẩm</label>
                            <select name="type" class="select form-control" required>
                                <option value="simple" {{ old('type', $product->type) == 'simple' ? 'selected' : '' }}>Sản phẩm đơn</option>
                                <option value="variable" {{ old('type', $product->type) == 'variable' ? 'selected' : '' }}>Sản phẩm biến thể</option>
                            </select>
                        </div>
                    </div>

                    {{-- Brand ID --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Brand ID</label>
                            <input type="number" name="brand_id" class="form-control" value="{{ old('brand_id', $product->brand_id) }}" required>
                        </div>
                    </div>

                    {{-- Danh mục --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Danh mục</label>
                            <select name="categories[]" class="select form-control" multiple required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->categories->contains($category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Mô tả ngắn --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Mô tả ngắn</label>
                            <textarea name="short_description" class="form-control" rows="2" required>{{ old('short_description', $product->short_description) }}</textarea>
                        </div>
                    </div>

                    {{-- Giá gốc --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Giá gốc</label>
                            <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price', $product->price) }}" required>
                        </div>
                    </div>

                    {{-- Giá sale --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Giá sale</label>
                            <input type="number" name="sale_price" step="0.01" class="form-control" value="{{ old('sale_price', $product->sale_price) }}">
                        </div>
                    </div>

                    {{-- Ngày sale --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Bắt đầu sale</label>
                            <input type="date" name="sale_price_start_at" class="form-control" value="{{ old('sale_price_start_at', optional($product->sale_price_start_at)->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Kết thúc sale</label>
                            <input type="date" name="sale_price_end_at" class="form-control" value="{{ old('sale_price_end_at', optional($product->sale_price_end_at)->format('Y-m-d')) }}">
                        </div>
                    </div>

                    {{-- Checkbox --}}
                    <div class="col-lg-4 col-sm-12 col-12">
                        <label class="d-block mb-1">Tùy chọn:</label>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="is_sale" name="is_sale" value="1" {{ old('is_sale', $product->is_sale) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_sale">Đang sale</label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="is_trending" name="is_trending" value="1" {{ old('is_trending', $product->is_trending) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_trending">Sản phẩm xu hướng</label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Hiển thị</label>
                        </div>
                    </div>

                    {{-- Mô tả chi tiết --}}
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Mô tả chi tiết</label>
                            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    {{-- Ảnh đại diện --}}
                    <div class="col-lg-6 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Ảnh đại diện</label>
                            <div class="image-upload">
                                <input type="file" id="thumbnailInput" name="thumbnail" accept="image/*">
                                <div class="image-uploads">
                                    <img src="{{ asset('assets/admin/img/icons/upload.svg') }}" alt="img">
                                    <h4>Kéo thả ảnh vào đây để tải lên</h4>
                                </div>
                            </div>

                            {{-- Preview --}}
                            <div class="mt-3" id="thumbnailPreviewArea">
                                @if($product->thumbnail)
                                    <img id="thumbnailPreview" src="{{ asset('storage/' . $product->thumbnail) }}" alt="Preview" style="max-width: 200px; border: 1px solid #ddd; padding: 5px;">
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Ảnh chi tiết --}}
                    <div class="col-lg-6 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Ảnh chi tiết (có thể chọn nhiều)</label>
                            <div class="image-upload">
                                <input type="file" id="imagesInput" name="images[]" accept="image/*" multiple>
                                <div class="image-uploads">
                                    <img src="{{ asset('assets/admin/img/icons/upload.svg') }}" alt="img">
                                    <h4>Kéo thả ảnh vào đây để tải lên</h4>
                                </div>
                            </div>

                            {{-- Preview ảnh chi tiết --}}
                            <div class="mt-3 d-flex flex-wrap" id="imagesPreviewArea" style="gap: 10px;">
                                @foreach($product->galleries as $gallery)
                                    <div style="position: relative;">
                                        <img src="{{ asset('storage/' . $gallery->image) }}" width="100" class="img-thumbnail me-2 mb-2">
                                        <div class="form-check text-center mt-2">
                                            <input type="checkbox" class="form-check-input" name="delete_images[]" value="{{ $gallery->id }}">
                                            <label class="form-check-label">Xóa</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Biến thể sản phẩm --}}
                    <div class="col-lg-12 mt-4">
                        <h4 class="mb-3">Danh sách biến thể</h4>

                        @if ($product->variants->count())
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Giá</th>
                                            <th>SKU</th>
                                            <th>Ảnh</th>
                                            <th>Giá trị thuộc tính</th>
                                            <th>Xóa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($product->variants as $i => $variant)
                                            <tr>
                                                <td>
                                                    <input type="number" name="variants[{{ $i }}][price]" class="form-control" value="{{ old("variants.$i.price", $variant->price) }}" required>
                                                </td>
                                                <td>
                                                    <input type="text" name="variants[{{ $i }}][sku]" class="form-control" value="{{ old("variants.$i.sku", $variant->sku) }}">
                                                </td>
                                                <td>
                                                    @if ($variant->thumbnail)
                                                        <img src="{{ asset('storage/' . $variant->thumbnail) }}" width="60" class="img-thumbnail mb-2">
                                                    @endif
                                                    <input type="file" name="variants[{{ $i }}][thumbnail]" class="form-control" accept="image/*">
                                                </td>
                                                <td>
                                                    @foreach ($variant->attributeValues as $attrValue)
                                                        <span class="badge bg-info text-dark">{{ $attrValue->attribute->name }}: {{ $attrValue->value }}</span>
                                                        <input type="hidden" name="variants[{{ $i }}][attribute_value_id][]" value="{{ $attrValue->id }}">
                                                    @endforeach
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" name="variants[{{ $i }}][delete]" value="1">
                                                </td>
                                                <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $variant->id }}">
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p><em>Chưa có biến thể nào cho sản phẩm này.</em></p>
                        @endif
                    </div>

                    {{-- Nút cập nhật --}}
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fa fa-save me-1"></i> Cập nhật sản phẩm
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                            <i class="fa fa-times me-1"></i> Hủy
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
