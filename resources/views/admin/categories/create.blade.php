@extends('admin.layouts.app')

@section('title', 'Thêm danh mục sản phẩm')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Thêm danh mục sản phẩm</h4>
            <h6>Tạo mới danh mục sản phẩm</h6>
        </div>
    </div>

    {{-- Include modal partial (partial sẽ render form Thêm khi không có $category) --}}
    @include('admin.categories.partials.modal', ['parentCategories' => $parentCategories ?? $allParentCategories ?? []])
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalEl = document.getElementById('categoryModal');
    if (modalEl) {
        if (typeof window.bindCategoryModal === 'function') {
            try { window.bindCategoryModal(); } catch(e){ console.warn(e); }
        }
        const bsModal = new bootstrap.Modal(modalEl);
        bsModal.show();
    }
});
</script>
@endsection
