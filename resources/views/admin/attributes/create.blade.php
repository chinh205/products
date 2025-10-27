@extends('admin.layouts.app')

@section('content')
<div class="content">
  <div class="page-header">
    <div class="page-title">
      <h4>Thêm thuộc tính</h4>
      <h6>Tạo thuộc tính mới cho sản phẩm</h6>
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

      <form action="{{ route('admin.attributes.store') }}" method="POST">
        @csrf

        <div class="row">
          {{-- Tên thuộc tính --}}
          <div class="col-lg-6 col-sm-12 mb-3">
            <label class="form-label">Tên thuộc tính</label>
            <input type="text" name="name" id="attribute-name" class="form-control" value="{{ old('name') }}" required>
          </div>

          {{-- Slug --}}
          <div class="col-lg-6 col-sm-12 mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required>
          </div>

          {{-- Là biến thể? --}}
          <div class="col-lg-6 col-sm-12 mb-3">
            <label class="form-label">Là thuộc tính biến thể?</label>
            <select name="is_variant" class="form-select">
              <option value="1" {{ old('is_variant', 1)==1?'selected':'' }}>Có</option>
              <option value="0" {{ old('is_variant', 1)==0?'selected':'' }}>Không</option>
            </select>
          </div>

          {{-- Hiển thị? --}}
          <div class="col-lg-6 col-sm-12 mb-3">
            <label class="form-label">Hiển thị?</label>
            <select name="is_active" class="form-select">
              <option value="1" {{ old('is_active', 1)==1?'selected':'' }}>Có</option>
              <option value="0" {{ old('is_active', 1)==0?'selected':'' }}>Không</option>
            </select>
          </div>
        </div>

        {{-- Danh sách giá trị --}}
        <div class="mb-3">
          <label class="form-label">Giá trị thuộc tính</label>
          <div id="values-list">
            <div class="row mb-2 value-row">
              <div class="col-md-6">
                <input type="text" name="values[0][name]" class="form-control" placeholder="Tên giá trị" required>
              </div>
              <div class="col-md-4 value-color-group">
                <input type="color" name="values[0][hex]" class="form-control form-control-color" value="#000000">
              </div>
              <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-value">X</button>
              </div>
            </div>
          </div>
          <button type="button" class="btn btn-success" id="add-value">
            <i class="fa fa-plus me-1"></i> Thêm giá trị
          </button>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-primary">
            <i class="fa fa-save me-1"></i> Lưu thuộc tính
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
  let idx = 1;
  function isColorAttr() {
    let n = document.getElementById('attribute-name').value.trim().toLowerCase();
    return ['color','màu'].includes(n);
  }
  function toggleColorPickers() {
    document.querySelectorAll('.value-color-group').forEach(el => {
      el.style.display = isColorAttr() ? 'block' : 'none';
    });
  }
  document.getElementById('attribute-name').addEventListener('input', toggleColorPickers);
  toggleColorPickers();

  document.getElementById('add-value').addEventListener('click', () => {
    let isColor = isColorAttr();
    let html = `
      <div class="row mb-2 value-row">
        <div class="col-md-6">
          <input type="text" name="values[${idx}][name]" class="form-control" placeholder="Tên giá trị" required>
        </div>
        <div class="col-md-4 value-color-group" style="${isColor? '':'display:none;'}">
          <input type="color" name="values[${idx}][hex]" class="form-control form-control-color" value="#000000">
        </div>
        <div class="col-md-2">
          <button type="button" class="btn btn-danger remove-value">X</button>
        </div>
      </div>`;
    document.getElementById('values-list').insertAdjacentHTML('beforeend', html);
    idx++;
  });

  document.addEventListener('click', e => {
    if (e.target.matches('.remove-value')) {
      e.target.closest('.value-row').remove();
    }
  });
</script>
@endpush
@endsection
