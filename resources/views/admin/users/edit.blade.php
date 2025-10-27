@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Sửa người dùng</h4>
            <h6>Chỉnh sửa thông tin người dùng</h6>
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

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Họ và tên</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Mật khẩu (Để trống nếu không muốn đổi)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone_number) }}" required>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Giới tính</label>
                            <select name="gender" class="form-control">
                                <option value="">-- Chọn --</option>
                                <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Nam</option>
                                <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Nữ</option>
                                <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Khác</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Ngày sinh</label>
                            <input type="date" name="birthday" class="form-control" value="{{ old('birthday', $user->birthday) }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Vai trò</label>
                            <select name="role" class="form-control" required>
                                <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Khách hàng</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Quản trị</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select name="status" class="form-control" required>
                                <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Hoạt động</option>
                                <option value="locked" {{ old('status', $user->status) == 'locked' ? 'selected' : '' }}>Khóa</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Tên ngân hàng</label>
                            <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $user->bank_name) }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Tên chủ tài khoản</label>
                            <input type="text" name="user_bank_name" class="form-control" value="{{ old('user_bank_name', $user->user_bank_name) }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Số tài khoản</label>
                            <input type="text" name="bank_account" class="form-control" value="{{ old('bank_account', $user->bank_account) }}">
                        </div>
                    </div>

                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Lý do khóa (nếu có)</label>
                            <textarea name="reason_lock" class="form-control" rows="2">{{ old('reason_lock', $user->reason_lock) }}</textarea>
                        </div>
                    </div>

                    <div class="col-lg-6 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Avatar</label>
                            <div class="image-upload">
                                <input type="file" id="avatarInput" name="avatar" accept="image/*">
                                <div class="image-uploads">
                                    <img src="{{ asset('assets/admin/img/icons/upload.svg') }}" alt="img">
                                    <h4>Kéo thả ảnh vào đây để tải lên</h4>
                                </div>
                            </div>
                            <div class="mt-3" id="avatarPreviewArea" @if($user->avatar) style="display: block;" @else style="display: none;" @endif>
                                <img id="avatarPreview" src="{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}" alt="Preview" style="max-width: 200px; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fa fa-save me-1"></i> Cập nhật tài khoản
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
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
        $('#avatarInput').on('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#avatarPreview').attr('src', e.target.result);
                    $('#avatarPreviewArea').show();
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
</script>
@endpush

@endsection
