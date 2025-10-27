@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Sửa thuộc tính</h4>
            <h6>Cập nhật thông tin thuộc tính</h6>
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

            <form action="{{ route('admin.attributes.update', $attribute) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Tên thuộc tính --}}
                    <div class="col-lg-6 col-sm-12 mb-3">
                        <label class="form-label">Tên thuộc tính</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $attribute->name) }}" required>
                    </div>

                    {{-- Slug --}}
                    <div class="col-lg-6 col-sm-12 mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $attribute->slug) }}" required>
                        <small class="text-muted">Slug không được trùng, để SEO thân thiện.</small>
                    </div>

                    {{-- Là biến thể? --}}
                    <div class="col-lg-6 col-sm-12 mb-3">
                        <label class="form-label">Là thuộc tính biến thể?</label>
                        <select name="is_variant" class="form-select">
                            <option value="1" {{ old('is_variant', $attribute->is_variant)==1 ? 'selected' : '' }}>Có</option>
                            <option value="0" {{ old('is_variant', $attribute->is_variant)==0 ? 'selected' : '' }}>Không</option>
                        </select>
                    </div>

                    {{-- Hiển thị? --}}
                    <div class="col-lg-6 col-sm-12 mb-3">
                        <label class="form-label">Hiển thị?</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ old('is_active', $attribute->is_active)==1 ? 'selected' : '' }}>Có</option>
                            <option value="0" {{ old('is_active', $attribute->is_active)==0 ? 'selected' : '' }}>Không</option>
                        </select>
                    </div>
                </div>

                {{-- Danh sách giá trị --}}
                <div class="mb-3">
                    <label class="form-label">Giá trị thuộc tính</label>
                    <div id="values-list">
                        @foreach($attribute->attributeValues as $i => $value)
                        <div class="row mb-2 value-row align-items-center">
                            <div class="col-md-5 mb-2">
                                <input type="text" name="values[{{ $i }}][name]" class="form-control" value="{{ old("values.$i.name", $value->value) }}" required>
                            </div>
                            @if(strtolower($attribute->name) == 'color' || strtolower($attribute->name) == 'màu')
                            <div class="col-md-3 mb-2 value-color-group">
                                <input type="color" name="values[{{ $i }}][hex]" class="form-control form-control-color" value="{{ old("values.$i.hex", $value->hex ?? '#000000') }}">
                            </div>
                            @endif
                            <div class="col-md-2 mb-2 text-center">
                                <input type="checkbox" name="values[{{ $i }}][delete]" value="1"> Xóa
                            </div>
                            <input type="hidden" name="values[{{ $i }}][id]" value="{{ $value->id }}">
                        </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-success" id="add-value">
                        <i class="fa fa-plus me-1"></i> Thêm giá trị
                    </button>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Cập nhật thuộc tính
                    </button>
                    <a href="{{ route('admin.attributes.index') }}" class="btn btn-secondary ms-2">
                        <i class="fa fa-times me-1"></i> Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let idx = {{ count($attribute->attributeValues) }};
    let isColor = "{{ strtolower($attribute->name) == 'color' || strtolower($attribute->name) == 'màu' ? '1' : '0' }}";

    document.getElementById('add-value').addEventListener('click', () => {
        let html = `
            <div class="row mb-2 value-row align-items-center">
                <div class="col-md-5 mb-2">
                    <input type="text" name="values[${idx}][name]" class="form-control" required>
                </div>
                ${isColor === '1' ? `
                <div class="col-md-3 mb-2 value-color-group">
                    <input type="color" name="values[${idx}][hex]" class="form-control form-control-color" value="#000000">
                </div>` : ''}
                <div class="col-md-2 mb-2 text-center">
                    <span class="text-muted">Mới</span>
                </div>
            </div>
        `;
        document.getElementById('values-list').insertAdjacentHTML('beforeend', html);
        idx++;
    });
</script>
@endpush
@endsection
