@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Cập Nhật Thương Hiệu</h4>
            <h6>Chỉnh sửa thông tin thương hiệu</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-6 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Tên Thương Hiệu</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $brand->name) }}" required>
                        </div>
                    </div>

                    <div class="col-lg-6 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $brand->slug) }}">
                        </div>
                    </div>

                    <div class="col-lg-6 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Trạng Thái</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ old('is_active', $brand->is_active) == 1 ? 'selected' : '' }}>Hiển thị</option>
                                <option value="0" {{ old('is_active', $brand->is_active) == 0 ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Logo</label>
                            <div class="image-upload">
                                <input type="file" id="logoInput" name="logo" accept="image/*">
                                <div class="image-uploads">
                                    <img src="{{ asset('assets/admin/img/icons/upload.svg') }}" alt="img">
                                    <h4>Kéo thả ảnh vào đây để tải lên</h4>
                                </div>
                            </div>

                            @if ($brand->logo)
                                <div class="mt-3">
                                    <label>Ảnh hiện tại:</label><br>
                                    <img src="{{ asset('storage/' . $brand->logo) }}" alt="Current Logo" style="max-width: 200px; border: 1px solid #ddd; padding: 5px;">
                                </div>
                            @endif

                            <div class="mt-3" id="logoPreviewArea" style="display: none;">
                                <label>Ảnh mới:</label><br>
                                <img id="logoPreview" src="" alt="Preview" style="max-width: 200px; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fa fa-save me-1"></i> Cập nhật
                    </button>
                    <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">
                        <i class="fa fa-times me-1"></i> Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function () {
        $('#logoInput').on('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#logoPreview').attr('src', e.target.result);
                    $('#logoPreviewArea').show();
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
</script>
@endpush

@endsection
