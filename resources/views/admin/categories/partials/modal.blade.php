{{-- ...existing code... --}}
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-2 shadow-sm">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">{{ isset($category) ? 'Sửa danh mục' : 'Thêm danh mục' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng">×</button>
            </div>

            <div class="modal-body">
                <form id="categoryModalForm" enctype="multipart/form-data"
                    method="POST"
                    action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}">
                    @csrf
                    @if(isset($category)) @method('PUT') @endif
                    <input type="hidden" name="category_id" id="modalCategoryId" value="{{ $category->id ?? '' }}">

                    <div class="row">
                        <!-- Left column: inputs -->
                        <div class="col-lg-6 col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="modalCategoryName" class="form-control" required value="{{ $category->name ?? '' }}">
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Thứ tự</label>
                                        <!-- Prevent negative values and show inline error -->
                                        <input type="number" name="ordinal" id="modalCategoryOrdinal" class="form-control" value="{{ $category->ordinal ?? 0 }}" min="0" step="1" oninput="if(this.value==='')return; if(parseInt(this.value) < 0) this.value = 0;">
                                        <div id="ordinalError" class="text-danger small mt-1" style="display:none;"></div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Trạng thái</label>
                                        <select name="is_active" id="modalCategoryIsActive" class="form-select">
                                            <option value="1" {{ (isset($category) && $category->is_active) || !isset($category) ? 'selected' : '' }}>Hiển thị</option>
                                            <option value="0" {{ isset($category) && !$category->is_active ? 'selected' : '' }}>Ẩn</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label d-block">Loại danh mục</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="type" value="parent" id="modal_type_parent" {{ empty($category->parent_id ?? null) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="modal_type_parent">Danh mục cha</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="type" value="child" id="modal_type_child" {{ !empty($category->parent_id ?? null) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="modal_type_child">Danh mục con</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-0">
                                <label class="form-label">Danh mục cha</label>
                                <select name="parent_id" id="modalCategoryParentId" class="form-select" {{ empty($category->parent_id ?? null) ? 'disabled' : '' }}>
                                    <option value="">-- Không có --</option>
                                    @php $parents = $parentCategories ?? $allParentCategories ?? []; @endphp
                                    @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}" {{ isset($category) && $category->parent_id == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Right column: icon + notes + actions -->
                        <div class="col-lg-6 col-sm-12">

                            <div class="form-group mb-3">
                                <label class="form-label">Reference / Slug</label>
                                <input type="text" name="slug" class="form-control" value="{{ $category->slug ?? '' }}" placeholder="Không bắt buộc — để trống hệ thống sẽ sinh">
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Icon (ảnh)</label>

                                <!-- Hidden real input (giữ id để JS hiện tại còn hoạt động) -->
                                <input type="file" name="icon" id="modalCategoryIcon" class="d-none" accept="image/*">

                                <!-- New uploader UI -->
                                <div id="fileUploader" class="border rounded p-3 d-flex align-items-center gap-3" role="button" tabindex="0">
                                    <div class="uploader-thumb rounded bg-white border d-flex align-items-center justify-content-center" style="width:96px;height:96px;overflow:hidden;">
                                        <img id="fileThumbImg" src="{{ $category->icon_url ?? asset('assets/admin/img/default-icon-sm.png') }}" alt="thumb" style="max-width:100%;max-height:100%;object-fit:contain;">
                                    </div>

                                    <div class="flex-grow-1">
                                        <div class="fw-semibold" id="fileTitle">{{ isset($category) && $category->icon ? \Str::afterLast($category->icon, '/') : 'Chưa chọn ảnh' }}</div>
                                        <div class="text-muted small">JPG, PNG, WEBP, SVG — tối đa 2MB</div>

                                        <div class="mt-2">
                                            <button type="button" id="selectImageBtn" class="btn btn-sm btn-outline-primary">Chọn ảnh</button>
                                            <button type="button" id="removeImageBtn" class="btn btn-sm btn-outline-danger ms-2" style="{{ isset($category->icon) ? '' : 'display:none;' }}">Xóa</button>
                                        </div>

                                        <div class="text-muted small mt-2">Kéo thả ảnh vào đây hoặc nhấn "Chọn ảnh"</div>
                                    </div>
                                </div>

                                <!-- existing preview (kept for compatibility with modal JS) -->

                            </div>

                        </div>
                    </div>

                    <!-- removed global bottom error box per request -->
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-submit btn-primary" id="modalCategorySubmitBtn">{{ isset($category) ? 'Cập nhật' : 'Lưu' }}</button>
                <button type="button" class="btn btn-cancel btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Harmonized modal styles */
    #categoryModal .modal-content {
        border-radius: 8px;
    }

    #categoryModal .modal-header {
        border-bottom: 1px solid #f1f1f1;
    }

    #categoryModal .form-label {
        font-weight: 600;
        font-size: .95rem;
    }

    .input-groupicon {
        position: relative;
    }

    .input-groupicon .addonset {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .btn-submit {
        min-width: 120px;
    }

    .btn-cancel {
        min-width: 100px;
    }

    /* uploader styles */
    #fileUploader{ background:#fbfcfe; border:1px dashed #e6eef9; padding:.75rem; cursor:pointer; }
    #fileUploader:focus{ outline:none; box-shadow:0 0 0 3px rgba(13,110,253,0.06); }
    #fileUploader.dragover{ border-color:rgba(13,110,253,0.85); background:rgba(13,110,253,0.03); }

    @media (max-width:575px) {
        #categoryModal .modal-dialog {
            max-width: 95%;
            margin: 1rem;
        }

        .uploader-thumb{ width:72px; height:72px }
    }
</style>

<script data-modal-script>
    (function() {
        function clearFieldErrors() {
            // hide inline ordinal error
            const ordErr = document.getElementById('ordinalError');
            if (ordErr) { ordErr.style.display = 'none'; ordErr.textContent = ''; }
            const ordinalEl = document.getElementById('modalCategoryOrdinal');
            if (ordinalEl) ordinalEl.classList.remove('is-invalid');
            // remove other field error indicators if needed
            const inputs = document.querySelectorAll('#categoryModal [name]');
            inputs.forEach(i => i.classList.remove('is-invalid'));
            const inlineErrs = document.querySelectorAll('#categoryModal .inline-field-error');
            inlineErrs.forEach(e => { e.style.display = 'none'; e.textContent = ''; });
        }

        function showFieldErrors(errors) {
            // errors is an object: { fieldName: [msg1,msg2], ... }
            let shown = false;
            Object.keys(errors).forEach(field => {
                const el = document.querySelector('#categoryModal [name="'+field+'"]');
                const msgs = errors[field];
                const text = Array.isArray(msgs) ? msgs.join(' ') : msgs;
                if (el) {
                    // try to find inline error container next to field
                    let container = el.closest('.form-group')?.querySelector('#'+field+'Error') ||
                                    el.closest('.form-group')?.querySelector('.inline-field-error');
                    if (!container) {
                        // create inline container
                        container = document.createElement('div');
                        container.className = 'text-danger small inline-field-error mt-1';
                        container.style.display = 'none';
                        // id for ordinal specifically
                        if (field === 'ordinal') container.id = 'ordinalError';
                        el.closest('.form-group')?.appendChild(container);
                    }
                    container.textContent = text;
                    container.style.display = 'block';
                    el.classList.add('is-invalid');
                    shown = true;
                }
            });
            // fallback: if no inline shown, alert first message
            if (!shown) {
                const firstKey = Object.keys(errors)[0];
                const firstMsg = Array.isArray(errors[firstKey]) ? errors[firstKey][0] : errors[firstKey];
                if (firstMsg) alert(firstMsg);
            }
        }

        function bindModal() {
            // show existing icon if available
            const current = document.getElementById('modalCurrentIconContainer');
            if (current && current.querySelector('img') && current.querySelector('img').src) current.style.display = '';

            // parent/child toggle
            const parentRadio = document.getElementById('modal_type_parent');
            const childRadio = document.getElementById('modal_type_child');
            const parentSelect = document.getElementById('modalCategoryParentId');
            if (parentRadio && childRadio && parentSelect) {
                parentRadio.addEventListener('change', () => {
                    parentSelect.disabled = true;
                    parentSelect.value = '';
                });
                childRadio.addEventListener('change', () => {
                    parentSelect.disabled = false;
                });
            }

            // icon preview
            const iconInput = document.getElementById('modalCategoryIcon');
            const iconPreview = document.getElementById('modalIconPreview');
            const iconPreviewImg = document.getElementById('modalIconPreviewImg');
            if (iconInput) {
                iconInput.addEventListener('change', function(e) {
                    const file = e.target.files && e.target.files[0];
                    if (file && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(ev) {
                            if (iconPreviewImg) iconPreviewImg.src = ev.target.result;
                            if (iconPreview) iconPreview.classList.remove('d-none');
                            const cur = document.getElementById('modalCurrentIconContainer');
                            if (cur) cur.style.display = 'none';
                        };
                        reader.readAsDataURL(file);
                    } else {
                        if (iconPreview) iconPreview.classList.add('d-none');
                    }
                });
            }

            // bind submit
            const submitBtn = document.getElementById('modalCategorySubmitBtn');
            if (submitBtn) {
                submitBtn.removeEventListener('click', submitModalForm);
                submitBtn.addEventListener('click', submitModalForm);
            }

            // uploader UI bindings kept if present
            const uploader = document.getElementById('fileUploader');
            const selectBtn = document.getElementById('selectImageBtn');
            const removeBtn = document.getElementById('removeImageBtn');
            const thumbImg = document.getElementById('fileThumbImg');
            const fileTitle = document.getElementById('fileTitle');
            const defaultThumb = '{{ asset("assets/admin/img/default-icon-sm.png") }}';
            function openDialog(){ if (iconInput) iconInput.click(); }
            if (selectBtn) selectBtn.addEventListener('click', e=>{ e.stopPropagation(); openDialog(); });
            if (uploader) {
                uploader.addEventListener('click', openDialog);
                uploader.addEventListener('keydown', e=>{ if (e.key==='Enter' || e.key===' ') { e.preventDefault(); openDialog(); } });
                uploader.addEventListener('dragover', e=>{ e.preventDefault(); uploader.classList.add('dragover'); });
                uploader.addEventListener('dragleave', ()=> uploader.classList.remove('dragover'));
                uploader.addEventListener('drop', e=> {
                    e.preventDefault(); uploader.classList.remove('dragover');
                    const files = (e.dataTransfer && e.dataTransfer.files) || [];
                    if (!files.length) return;
                    try { iconInput.files = files; }
                    catch (err) {
                        const dt = new DataTransfer(); dt.items.add(files[0]); iconInput.files = dt.files;
                    }
                    iconInput.dispatchEvent(new Event('change', { bubbles: true }));
                });
            }
            if (removeBtn) removeBtn.addEventListener('click', e=> {
                e.stopPropagation();
                try { iconInput.value = ''; } catch(err){}
                if (thumbImg) thumbImg.src = defaultThumb;
                if (fileTitle) fileTitle.textContent = 'Chưa chọn ảnh';
                removeBtn.style.display = 'none';
                document.getElementById('modalIconPreview')?.classList.add('d-none');
                document.getElementById('modalCurrentIconContainer')?.classList.remove('d-none');
            });
            if (iconInput) iconInput.addEventListener('change', function(){
                const f = this.files && this.files[0];
                if (!f) return;
                if (fileTitle) fileTitle.textContent = f.name;
                if (removeBtn) removeBtn.style.display = '';
                const reader = new FileReader();
                reader.onload = function(ev){ if (thumbImg) thumbImg.src = ev.target.result; };
                reader.readAsDataURL(f);
            });
        }

        function submitModalForm() {
            const form = document.getElementById('categoryModalForm');
            if (!form) return;

            clearFieldErrors();

            // client-side validate ordinal >= 0
            const ordinalEl = document.getElementById('modalCategoryOrdinal');
            if (ordinalEl) {
                const val = parseInt(ordinalEl.value, 10);
                if (isNaN(val) || val < 0) {
                    const ordinalError = document.getElementById('ordinalError');
                    if (ordinalError) {
                        ordinalError.style.display = 'block';
                        ordinalError.textContent = 'Thứ tự phải là số nguyên >= 0.';
                    }
                    ordinalEl.classList.add('is-invalid');
                    ordinalEl.focus();
                    return;
                }
            }

            const formData = new FormData(form);
            const btn = document.getElementById('modalCategorySubmitBtn');
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Đang xử lý';

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(r => {
                if (!r.ok && r.status !== 422) throw new Error('Network');
                return r.json().catch(() => ({ success: false, message: 'Invalid response' }));
            })
            .then(data => {
                if (data.success) {
                    const modalEl = document.getElementById('categoryModal');
                    const bs = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    bs.hide();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Thành công', text: data.message || 'Đã lưu', timer: 1200, showConfirmButton: false }).then(()=> location.reload());
                    } else location.reload();
                } else {
                    if (data.errors) {
                        showFieldErrors(data.errors);
                    } else if (data.message) {
                        alert(data.message);
                    }
                }
            })
            .catch(err => {
                console.error(err);
                alert('Có lỗi xảy ra.');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = orig;
            });
        }

        window.bindCategoryModal = bindModal;
        if (document.getElementById('categoryModal')) bindModal();
    })();
</script>
{{-- ...existing code... --}}
