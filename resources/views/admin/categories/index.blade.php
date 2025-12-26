@extends('admin.layouts.app')

@section('content')

@section('title', 'Danh mục sản phẩm')

<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Danh mục sản phẩm</h4>
            <h6>Xem/Danh mục sản phẩm</h6>
        </div>
        <div class="page-btn">
            <button type="button" class="btn btn-added" onclick="loadModal('{{ route('admin.categories.create') }}')">
                <img src="{{ asset('assets/admin/img/icons/plus.svg') }}" class="me-1" alt="img">Thêm danh mục
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-top">
                <div class="search-set">
                    <div class="search-input">
                        <a class="btn btn-searchset">
                            <img src="{{ asset('assets/admin/img/icons/search-white.svg') }}" alt="img">
                        </a>
                    </div>
                </div>
                <div class="wordset">
                    <ul>
                        <li>
                            <a data-bs-toggle="tooltip" title="pdf">
                                <img src="{{ asset('assets/admin/img/icons/pdf.svg') }}" alt="img">
                            </a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" title="excel">
                                <img src="{{ asset('assets/admin/img/icons/excel.svg') }}" alt="img">
                            </a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" title="print">
                                <img src="{{ asset('assets/admin/img/icons/printer.svg') }}" alt="img">
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card" id="filter_inputs">
                <div class="card-body pb-0">
                    <div class="row">
                        <div class="col-lg-1 col-sm-6 col-12 ms-auto">
                            <div class="form-group">
                                <a class="btn btn-filters ms-auto">
                                    <img src="{{ asset('assets/admin/img/icons/search-whites.svg') }}" alt="img">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Ảnh</th>
                            <th>Tên</th>
                            <th>Tên Cha</th>
                            <th>Đường dẫn</th>
                            <th>Số Sản phẩm</th>
                            <th>Thứ Tự</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $index => $category)
                        <tr>
                            {{-- STT --}}
                            <td>{{ ($categories->currentPage() - 1) * $categories->perPage() + $index + 1 }}</td>

                            {{-- Icon --}}
                            <td>
                                @if($category->icon)
                                    @php
                                        $iconUrl = $category->icon_url;
                                        if (!$iconUrl) {
                                            $iconUrl = asset('storage/' . ltrim($category->icon, '/'));
                                        }
                                    @endphp
                                    <img src="{{ $iconUrl }}"
                                         alt="{{ $category->name }}"
                                         onerror="this.onerror=null; this.parentElement.innerHTML='<span class=\'text-muted\'>-</span>';"
                                         style="max-width: 50px; max-height: 50px; object-fit: contain; border-radius: 4px; cursor: pointer;"
                                         title="Click để xem ảnh lớn"
                                         onclick="window.open('{{ $iconUrl }}', '_blank')">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Name --}}
                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>

                            {{-- Parent --}}
                            <td>
                                @if($category->parent)
                                    <span class="badges bg-lightgreen">{{ $category->parent->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Slug --}}
                            <td>
                                <code style="font-size: 11px; background: #f5f5f5; padding: 3px 8px; border-radius: 3px; color: #666;">{{ $category->slug }}</code>
                            </td>

                            {{-- Sản phẩm --}}
                            <td>
                                @php
                                    $productCount = $category->products->count();
                                @endphp
                                @if($productCount > 0)
                                    <span class="badges bg-lightgreen">{{ $productCount }}</span>
                                @else
                                    <span class="text-muted">0</span>
                                @endif
                            </td>

                            {{-- Ordinal --}}
                            <td>
                                <span class="badges bg-lightyellow">{{ $category->ordinal }}</span>
                            </td>

                            {{-- Active --}}
                            <td>
                                <div class="status-toggle d-flex justify-content-between align-items-center">
                                    <input type="checkbox"
                                           id="category{{ $category->id }}"
                                           class="check category-toggle"
                                           data-id="{{ $category->id }}"
                                           data-url="{{ route('admin.categories.toggle', $category->id) }}"
                                           {{ $category->is_active ? 'checked' : '' }}>
                                    <label for="category{{ $category->id }}" class="checktoggle">checkbox</label>
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn btn-link p-0 me-2" onclick="loadModal('{{ route('admin.categories.edit', $category->id) }}')" title="Sửa">
                                        <img src="{{ asset('assets/admin/img/icons/edit.svg') }}" alt="Sửa" style="width: 18px; height: 18px;">
                                    </button>
                                    <a class="me-2" href="{{ route('admin.categories.show', $category) }}" title="Xem chi tiết">
                                        <img src="{{ asset('assets/admin/img/icons/eye.svg') }}" alt="Xem" style="width: 18px; height: 18px;">
                                    </a>
                                    <button type="button"
                                        class="confirm-text btn btn-link p-0"
                                        data-url="{{ route('admin.categories.destroy', $category) }}"
                                        data-id="{{ $category->id }}"
                                        title="Xóa">
                                        <img src="{{ asset('assets/admin/img/icons/delete.svg') }}" alt="Xóa" style="width: 18px; height: 18px;">
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- CSS để ẩn global loader khi submit form AJAX --}}
<style>
    /* Ẩn loader khi submit form qua AJAX */
    body.form-submitting #global-loader {
        display: none !important;
    }
</style>

{{-- Modal removed from here. Modal will be loaded via AJAX from create/edit routes. --}}

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tắt global loader khi trang load xong
    const globalLoader = document.getElementById('global-loader');
    if (globalLoader) {
        globalLoader.style.display = 'none';
    }
    document.body.classList.remove('loading');

    // Handle parent/child toggle not needed here (modal handles it)
    // Preview and form submit handled inside modal loaded via AJAX

    // Xử lý toggle active cho danh mục
    document.querySelectorAll('.category-toggle').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const categoryId = this.dataset.id;
            const url = this.dataset.url;
            const isChecked = this.checked;
            const originalState = !isChecked;

            const globalLoader = document.getElementById('global-loader');
            if (globalLoader) {
                globalLoader.style.display = 'none';
            }
            document.body.classList.add('form-submitting');

            this.disabled = true;

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    is_active: isChecked
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công!',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                } else {
                    this.checked = originalState;
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi!',
                            text: data.message || 'Không thể thay đổi trạng thái.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        alert(data.message || 'Lỗi!');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.checked = originalState;
                alert('Có lỗi xảy ra. Vui lòng thử lại.');
            })
            .finally(() => {
                this.disabled = false;
                if (globalLoader) {
                    globalLoader.style.display = 'none';
                }
            });
        });
    });
});

// Load modal HTML from given URL (create/edit routes must return view that includes partial modal)
function loadModal(url) {
    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(resp => {
            if (!resp.ok) throw new Error('Network response was not ok');
            return resp.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const modalEl = doc.querySelector('#categoryModal');
            const modalScript = doc.querySelector('script[data-modal-script]');

            if (!modalEl) {
                alert('Không tìm thấy form modal từ đường dẫn: ' + url);
                return;
            }

            // Remove existing modal if present
            const existing = document.getElementById('categoryModal');
            if (existing) existing.remove();

            // Insert modal HTML into body
            document.body.insertAdjacentHTML('beforeend', modalEl.outerHTML);

            // If modal script exists, evaluate it
            if (modalScript) {
                const s = document.createElement('script');
                s.type = 'text/javascript';
                s.text = modalScript.textContent || modalScript.innerText;
                s.setAttribute('data-modal-script-executed', Date.now());
                document.body.appendChild(s);
            } else if (window.bindCategoryModal) {
                try { window.bindCategoryModal(); } catch(e) { console.warn(e); }
            }

            // Show modal
            const modalElement = document.getElementById('categoryModal');
            const bsModal = new bootstrap.Modal(modalElement);
            bsModal.show();
        })
        .catch(err => {
            console.error(err);
            alert('Không thể load form. Vui lòng thử lại.');
        });
}
</script>
@endsection
