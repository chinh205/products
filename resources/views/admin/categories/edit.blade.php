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
                            <label>Icon (Ảnh)</label>

                            {{-- Hiển thị icon hiện tại nếu có --}}
                            @if($category->icon)
                                <div class="mb-3">
                                    <label class="form-label">Icon hiện tại:</label>
                                    <div>
                                        <img src="{{ $category->icon_url }}" alt="{{ $category->name }}"
                                             class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                    </div>
                                </div>
                            @endif

                            <input type="file" name="icon" class="form-control" accept="image/*">
                            <small class="text-muted">Định dạng: JPG, PNG, WEBP, SVG. Tối đa 2MB. Để trống nếu không muốn thay đổi.</small>

                            {{-- Preview icon mới khi chọn --}}
                            <div class="mt-2" id="iconPreview" style="display: none;">
                                <label class="form-label">Preview icon mới:</label>
                                <div>
                                    <img id="iconPreviewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                </div>
                            </div>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preview icon khi chọn file mới
        const iconInput = document.querySelector('input[name="icon"]');
        const iconPreview = document.getElementById('iconPreview');
        const iconPreviewImg = document.getElementById('iconPreviewImg');

        if (iconInput) {
            iconInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        iconPreviewImg.src = e.target.result;
                        iconPreview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    iconPreview.style.display = 'none';
                }
            });
        }
    });
</script>

@endsection
