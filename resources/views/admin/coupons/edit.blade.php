@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Sửa Mã Giảm Giá</h4>
            <h6>Chỉnh sửa thông tin mã giảm giá</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Thông tin cơ bản --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Thông tin cơ bản</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Mã giảm giá <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $coupon->code) }}">
                        @error('code')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $coupon->title) }}">
                        @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mô tả</label>
                        <input type="text" name="description" class="form-control" value="{{ old('description', $coupon->description) }}">
                        @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giảm giá <span class="text-danger">*</span></label>
                        <input type="number" name="discount_value" step="0.01" class="form-control" value="{{ old('discount_value', $coupon->discount_value) }}">
                        @error('discount_value')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kiểu giảm giá <span class="text-danger">*</span></label>
                        <select name="discount_type" class="form-select">
                            <option value="percent" {{ old('discount_type', $coupon->discount_type)=='percent'?'selected':'' }}>Phần trăm (%)</option>
                            <option value="fixed" {{ old('discount_type', $coupon->discount_type)=='fixed'?'selected':'' }}>Cố định (₫)</option>
                        </select>
                        @error('discount_type')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    {{-- Nhóm khách hàng --}}
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Nhóm khách áp dụng</label>
                            @php
                            $selectedGroups = old('user_group', $coupon->user_group ?? []);
                            @endphp
                            <select name="user_group[]" class="select form-control select2" multiple required>
                                <option value="guest" {{ in_array('guest', $selectedGroups) ? 'selected' : '' }}>Khách</option>
                                <option value="member" {{ in_array('member', $selectedGroups) ? 'selected' : '' }}>Thành viên</option>
                                <option value="vip" {{ in_array('vip', $selectedGroups) ? 'selected' : '' }}>VIP</option>
                            </select>
                            @error('user_group')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                </div>
            </div>
        </div>

        {{-- Hạn sử dụng & Trạng thái --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Hạn sử dụng & Trạng thái</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Ngày bắt đầu</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($coupon->start_date)->format('Y-m-d')) }}">
                        @error('start_date')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Ngày kết thúc</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional($coupon->end_date)->format('Y-m-d')) }}">
                        @error('end_date')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3 d-flex align-items-center">
                        <div class="form-check mt-2">
                            <input type="hidden" name="is_expired" value="0">
                            <input type="checkbox" class="form-check-input" id="is_expired" name="is_expired" value="1" {{ old('is_expired', $coupon->is_expired)?'checked':'' }}>
                            <label class="form-check-label" for="is_expired">Có hạn dùng</label>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-center">
                        <div class="form-check mt-2">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $coupon->is_active)?'checked':'' }}>
                            <label class="form-check-label" for="is_active">Kích hoạt</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ràng Buộc Mã Giảm Giá --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Ràng Buộc Mã Giảm Giá</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Giá trị đơn tối thiểu</label>
                        <input type="number" name="min_order_value" step="0.01" class="form-control" value="{{ old('min_order_value', $coupon->restriction->min_order_value ?? 0) }}">
                        @error('min_order_value')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Giá trị giảm tối đa</label>
                        <input type="number" name="max_discount_value" step="0.01" class="form-control" value="{{ old('max_discount_value', $coupon->restriction->max_discount_value ?? 0) }}">
                        @error('max_discount_value')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    {{-- Danh mục --}}
                   <div class="col-lg-4 col-sm-6 col-12">
    <div class="form-group">
        <label>Danh mục áp dụng</label>
        @php
            $selectedCategories = old('valid_categories', json_decode(optional($coupon->restriction)->valid_categories, true) ?? []);
        @endphp
        <select name="valid_categories[]" class="select form-control select2" multiple required>
            @foreach($allCategories as $cat)
                <option value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCategories) ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('valid_categories')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>

                    {{-- Sản phẩm --}}
                    <div class="col-lg-4 col-sm-6 col-12">
    <div class="form-group">
        <label>Sản phẩm áp dụng</label>
        @php
            $selectedProducts = old('valid_products', json_decode(optional($coupon->restriction)->valid_products, true) ?? []);
        @endphp
        <select name="valid_products[]" class="select form-control select2" multiple>
            @foreach($allProducts as $prod)
                <option value="{{ $prod->id }}" {{ in_array($prod->id, $selectedProducts) ? 'selected' : '' }}>
                    {{ $prod->name }}
                </option>
            @endforeach
        </select>
        @error('valid_products')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>

                </div>
            </div>
        </div>

        {{-- Giới hạn sử dụng --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Giới hạn sử dụng</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Số lần sử dụng tối đa</label>
                        <input type="number" name="usage_limit" class="form-control" value="{{ old('usage_limit', $coupon->usage_limit ?? 0) }}">
                        @error('usage_limit')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Nút Lưu / Hủy --}}
        <div class="text-end mb-4">
            <button type="submit" class="btn btn-primary me-2">
                <i class="fa fa-save me-1"></i> Cập nhật mã giảm giá
            </button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
                <i class="fa fa-times me-1"></i> Hủy
            </a>
        </div>
    </form>
</div>
@endsection
