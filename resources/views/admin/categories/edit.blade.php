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

    {{-- Include modal partial and open it when visiting this route directly --}}
    @include('admin.categories.partials.modal', ['category' => $category, 'parentCategories' => $parentCategories])
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // If modal exists (partial rendered), ensure bindings and open it
    const modalEl = document.getElementById('categoryModal');
    if (modalEl) {
        if (typeof window.bindCategoryModal === 'function') {
            try { window.bindCategoryModal(); } catch(e) { console.warn(e); }
        }
        const bsModal = new bootstrap.Modal(modalEl);
        bsModal.show();
    }
});
</script>

@endsection
