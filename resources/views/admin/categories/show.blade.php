@extends('admin.layouts.app')

@section('title', 'Xem danh mục')

@section('content')
<div class="content">
    <div class="page-header d-flex align-items-center justify-content-between">
        <div>
            <h4 class="mb-1">{{ $category->name }}</h4>
            <small class="text-muted">Chi tiết danh mục & danh sách sản phẩm</small>
        </div>

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.history.back()">Quay lại</button>
            <button type="button" class="btn btn-sm btn-primary" onclick="loadModal('{{ route('admin.categories.edit', $category->id) }}')">Sửa danh mục</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-secondary">Danh sách</a>
        </div>
    </div>

    <div class="row mt-3 g-3">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div style="width:140px;height:140px;margin:0 auto 12px;border-radius:8px;overflow:hidden;background:#fff;display:flex;align-items:center;justify-content:center;">
                        @if($category->icon_url)
                            <img src="{{ $category->icon_url }}" alt="{{ $category->name }}" style="max-width:120px;max-height:120px;object-fit:contain;">
                        @elseif($category->icon)
                            <img src="{{ asset('storage/' . ltrim($category->icon, '/')) }}" alt="{{ $category->name }}" style="max-width:120px;max-height:120px;object-fit:contain;">
                        @else
                            <img src="{{ asset('assets/admin/img/default-icon-sm.png') }}" alt="no-icon" style="max-width:120px;max-height:120px;object-fit:contain;">
                        @endif
                    </div>

                    <h5 class="mb-1">{{ $category->name }}</h5>
                    <div class="mb-2"><code class="text-muted">{{ $category->slug }}</code></div>

                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <span class="badges bg-lightyellow">Thứ tự: {{ $category->ordinal }}</span>
                        <span class="badges {{ $category->is_active ? 'bg-lightgreen' : 'bg-lightred' }}">{{ $category->is_active ? 'Hiển thị' : 'Ẩn' }}</span>
                    </div>

                    <div class="mt-3 text-muted small">
                        <div>Danh mục cha: {{ $category->parent ? $category->parent->name : '-' }}</div>
                        <div>Số sản phẩm: {{ $category->products->count() }}</div>
                    </div>
                </div>
            </div>

            <div class="card mt-3 shadow-sm">
                <div class="card-body">
                    <h6 class="mb-2">Hành động</h6>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary" onclick="loadModal('{{ route('admin.categories.edit', $category->id) }}')">Sửa</button>
                        <a href="{{ route('admin.products.create', ['category_id' => $category->id]) }}" class="btn btn-outline-success">Thêm sản phẩm vào danh mục</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:48px">#</th>
                                    <th style="width:72px">Ảnh</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Mã/SKU</th>
                                    <th style="width:120px">Giá</th>
                                    <th style="width:90px">Kho</th>
                                    <th style="width:110px">Trạng thái</th>
                                    <th style="width:110px">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $productsList = $products ?? $category->products;
                                @endphp

                                @forelse($productsList as $i => $product)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        @if($product->thumbnail_url ?? false)
                                            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" style="width:48px;height:48px;object-fit:cover;border-radius:4px;">
                                        @elseif($product->images && $product->images->first())
                                            <img src="{{ asset('storage/' . ltrim($product->images->first()->path, '/')) }}" alt="{{ $product->name }}" style="width:48px;height:48px;object-fit:cover;border-radius:4px;">
                                        @else
                                            <img src="{{ asset('assets/admin/img/default-product.png') }}" alt="no-img" style="width:48px;height:48px;object-fit:cover;border-radius:4px;">
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.products.show', $product) }}" class="text-dark fw-medium">{{ $product->name }}</a>
                                        <div class="text-muted small">{{ Str::limit($product->short_description ?? '', 60) }}</div>
                                    </td>
                                    <td>{{ $product->sku ?? '-' }}</td>
                                    <td>{{ number_format($product->price ?? 0, 0, ',', '.') }}đ</td>
                                    <td>{{ $product->stock ?? 0 }}</td>
                                    <td>
                                        @if($product->is_active)
                                            <span class="badges bg-lightgreen">Hiển thị</span>
                                        @else
                                            <span class="badges bg-lightred">Ẩn</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-light" title="Xem"><img src="{{ asset('assets/admin/img/icons/eye.svg') }}" alt="xem" style="width:16px"></a>
                                        <button type="button" class="btn btn-sm btn-light" onclick="loadModal('{{ route('admin.products.edit', $product->id) }}')" title="Sửa"><img src="{{ asset('assets/admin/img/icons/edit.svg') }}" style="width:16px"></button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Không có sản phẩm trong danh mục này.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($productsList, 'links'))
                    <div class="p-3">
                        {{ $productsList->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Open modal when route rendered directly (edit/create behavior) --}}
@includeWhen(true, 'admin.categories.partials.modal', ['category' => $category, 'parentCategories' => $parentCategories ?? $allParentCategories ?? []])

<script>
document.addEventListener('DOMContentLoaded', function(){
    // if partial modal included (for direct route), open it
    const modalEl = document.getElementById('categoryModal');
    if (modalEl) {
        if (typeof window.bindCategoryModal === 'function') {
            try { window.bindCategoryModal(); } catch(e) { console.warn(e); }
        }
        const bs = new bootstrap.Modal(modalEl);
        // don't auto-show if this page is used only to display detail;
        // show only when route intended to open modal directly (optional)
        if (window.location.search.includes('openModal=1')) bs.show();
    }
});
</script>
@endsection
