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
            <button type="button" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#categoryModal" onclick="openCreateModal()">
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
                            <th>Icon</th>
                            <th>Name</th>
                            <th>Parent</th>
                            <th>Slug</th>
                            <th>Sản phẩm</th>
                            <th>Ordinal</th>
                            <th>Active</th>
                            <th>Actions</th>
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
                                        // Tạo URL cho icon - kiểm tra nhiều cách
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
                                    <button type="button" class="btn btn-link p-0 me-2" onclick="openEditModal({{ $category->id }})" title="Sửa">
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

{{-- Modal Form --}}
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">Thêm Danh Mục</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="modalErrors" class="alert alert-danger" style="display: none;">
                    <ul id="errorList" style="margin-bottom: 0;"></ul>
                </div>

                <form id="categoryForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    <input type="hidden" name="category_id" id="categoryId">

                    <div class="row">
                        {{-- Tên danh mục --}}
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Tên danh mục *</label>
                                <input type="text" name="name" id="categoryName" class="form-control" required>
                            </div>

                            <div class="form-group mb-3">
                                <label>Thứ tự hiển thị *</label>
                                <input type="number" name="ordinal" id="categoryOrdinal" class="form-control" required value="0">
                            </div>

                            <div class="form-group mb-3">
                                <label>Trạng thái *</label>
                                <select name="is_active" id="categoryIsActive" class="form-control" required>
                                    <option value="1">Hiển thị</option>
                                    <option value="0">Ẩn</option>
                                </select>
                            </div>
                        </div>

                        {{-- Loại danh mục + Danh mục cha --}}
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Loại danh mục</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" value="parent" id="type_parent" checked>
                                    <label class="form-check-label" for="type_parent">Danh mục cha</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" value="child" id="type_child">
                                    <label class="form-check-label" for="type_child">Danh mục con</label>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label>Danh mục cha</label>
                                <select name="parent_id" id="categoryParentId" class="form-control">
                                    <option value="">-- Không có --</option>
                                    @foreach($allParentCategories as $parent)
                                        <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Chỉ hiển thị danh mục cha đang hoạt động</small>
                            </div>

                            <div class="form-group mb-3">
                                <label>Icon (Ảnh)</label>
                                <input type="file" name="icon" id="categoryIcon" class="form-control" accept="image/*">
                                <small class="text-muted">Định dạng: JPG, PNG, WEBP, SVG. Tối đa 2MB</small>

                                {{-- Icon hiện tại (khi edit) --}}
                                <div id="currentIconContainer" class="mt-2" style="display: none;">
                                    <label class="form-label">Icon hiện tại:</label>
                                    <div>
                                        <img id="currentIconImg" src="" alt="Current Icon" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                    </div>
                                </div>

                                {{-- Preview icon mới --}}
                                <div class="mt-2" id="iconPreview" style="display: none;">
                                    <label class="form-label">Preview icon mới:</label>
                                    <div>
                                        <img id="iconPreviewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" onclick="submitCategoryForm()">Lưu</button>
            </div>
        </div>
    </div>
</div>

<script>
let categoriesData = @json($allCategories);

function openCreateModal() {
    // Reset form
    document.getElementById('categoryForm').reset();
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('categoryForm').action = '{{ route("admin.categories.store") }}';
    document.getElementById('categoryModalLabel').textContent = 'Thêm Danh Mục';
    document.getElementById('categoryId').value = '';
    document.getElementById('modalErrors').style.display = 'none';
    document.getElementById('iconPreview').style.display = 'none';
    document.getElementById('currentIconContainer').style.display = 'none';

    // Reset parent select
    document.getElementById('type_parent').checked = true;
    document.getElementById('categoryParentId').disabled = true;
    document.getElementById('categoryParentId').value = '';
}

function openEditModal(categoryId) {
    const category = categoriesData.find(c => c.id === categoryId);
    if (!category) return;

    // Fill form
    document.getElementById('categoryId').value = category.id;
    document.getElementById('categoryName').value = category.name;
    document.getElementById('categoryOrdinal').value = category.ordinal;
    document.getElementById('categoryIsActive').value = category.is_active ? '1' : '0';
    document.getElementById('categoryParentId').value = category.parent_id || '';

    // Set form method
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('categoryForm').action = '{{ route("admin.categories.update", ":id") }}'.replace(':id', categoryId);
    document.getElementById('categoryModalLabel').textContent = 'Sửa Danh Mục';

    // Show/hide parent select based on parent_id
    if (category.parent_id) {
        document.getElementById('type_child').checked = true;
        document.getElementById('categoryParentId').disabled = false;
    } else {
        document.getElementById('type_parent').checked = true;
        document.getElementById('categoryParentId').disabled = true;
    }

    // Show current icon if exists
    if (category.icon) {
        // Use icon_url from model (already appended)
        const iconUrl = category.icon_url || (category.icon.startsWith('http')
            ? category.icon
            : `/storage/${category.icon}`);
        document.getElementById('currentIconImg').src = iconUrl;
        document.getElementById('currentIconContainer').style.display = 'block';
    } else {
        document.getElementById('currentIconContainer').style.display = 'none';
    }

    // Reset preview
    document.getElementById('iconPreview').style.display = 'none';
    document.getElementById('categoryIcon').value = '';
    document.getElementById('modalErrors').style.display = 'none';

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('categoryModal'));
    modal.show();
}

// Handle parent/child radio buttons
document.addEventListener('DOMContentLoaded', function() {
    // Tắt global loader khi trang load xong
    const globalLoader = document.getElementById('global-loader');
    if (globalLoader) {
        globalLoader.style.display = 'none';
    }
    // Xóa class loading từ body
    document.body.classList.remove('loading');

    const parentRadio = document.getElementById('type_parent');
    const childRadio = document.getElementById('type_child');
    const parentSelect = document.getElementById('categoryParentId');

    if (parentRadio && childRadio && parentSelect) {
        parentRadio.addEventListener('click', function() {
            parentSelect.disabled = true;
            parentSelect.value = '';
        });

        childRadio.addEventListener('click', function() {
            parentSelect.disabled = false;
        });
    }

    // Preview icon
    const iconInput = document.getElementById('categoryIcon');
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

    // Ngăn chặn form submit thông thường (tránh reload trang)
    const categoryForm = document.getElementById('categoryForm');
    if (categoryForm) {
        categoryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitCategoryForm();
        });
    }

    // Xử lý toggle active cho danh mục
    document.querySelectorAll('.category-toggle').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const categoryId = this.dataset.id;
            const url = this.dataset.url;
            const isChecked = this.checked;
            const originalState = !isChecked; // Lưu trạng thái ban đầu

            // Tắt global loader
            const globalLoader = document.getElementById('global-loader');
            if (globalLoader) {
                globalLoader.style.display = 'none';
            }
            document.body.classList.add('form-submitting');

            // Disable toggle trong lúc xử lý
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
                    // Thành công, giữ nguyên trạng thái toggle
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
                    // Lỗi, revert lại trạng thái cũ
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
                // Revert lại trạng thái cũ
                this.checked = originalState;
                alert('Có lỗi xảy ra. Vui lòng thử lại.');
            })
            .finally(() => {
                // Enable lại toggle
                this.disabled = false;
                if (globalLoader) {
                    globalLoader.style.display = 'none';
                }
            });
        });
    });
});

function submitCategoryForm() {
    const form = document.getElementById('categoryForm');
    const formData = new FormData(form);
    const method = document.getElementById('formMethod').value;
    const action = form.action;
    const categoryId = document.getElementById('categoryId').value;

    // Add method override
    if (method === 'PUT') {
        formData.append('_method', 'PUT');
    }

    // Hide previous errors
    document.getElementById('modalErrors').style.display = 'none';
    document.getElementById('errorList').innerHTML = '';

    // Tắt global loader và thêm class để ngăn nó hiện lại
    const globalLoader = document.getElementById('global-loader');
    if (globalLoader) {
        globalLoader.style.display = 'none';
    }
    // Thêm class để ngăn loader hiện lại
    document.body.classList.add('form-submitting');

    // Show loading chỉ trên button
    const submitBtn = event.target;
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Đang xử lý...';

    fetch(action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => {
        // Check if response is ok
        if (!response.ok && response.status !== 422) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Close modal trước
            const modal = bootstrap.Modal.getInstance(document.getElementById('categoryModal'));
            modal.hide();

            // Show success message
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    text: data.message || 'Thao tác thành công!',
                    timer: 1500,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(() => {
                    // Reload trang sau khi đóng thông báo
                    window.location.reload();
                });
            } else {
                alert(data.message || 'Thành công!');
                window.location.reload();
            }
        } else {
            // Show errors
            let errorHtml = '';
            if (data.errors) {
                Object.keys(data.errors).forEach(key => {
                    data.errors[key].forEach(error => {
                        errorHtml += '<li>' + error + '</li>';
                    });
                });
            } else if (data.message) {
                errorHtml = '<li>' + data.message + '</li>';
            }

            if (errorHtml) {
                document.getElementById('errorList').innerHTML = errorHtml;
                document.getElementById('modalErrors').style.display = 'block';
                // Scroll to top of modal
                document.getElementById('modalErrors').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra. Vui lòng thử lại.');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
        // Đảm bảo global loader bị tắt và giữ class để ngăn nó hiện lại
        if (globalLoader) {
            globalLoader.style.display = 'none';
        }
        // Giữ class form-submitting để ngăn loader hiện lại
        document.body.classList.add('form-submitting');
    });
}
</script>
@endsection
