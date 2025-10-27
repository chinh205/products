<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>Đăng ký - Pos admin template</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/admin/img/favicon.jpg') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">

</head>
<body class="account-page">
<style>
    .form-addons select {
    width: 100%;
    border: none;
    outline: none;
    padding: 10px 35px 10px 10px; /* padding phải để chừa khoảng cho icon */
    border-radius: 5px;
    background: #f5f5f5;
    appearance: none; /* Ẩn style mặc định của select */
}

.form-addons {
    position: relative;
}

.form-addons img {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
}

</style>
<div class="main-wrapper">
    <div class="account-content">
        <div class="login-wrapper">
            <div class="login-content">
                <div class="login-userset">
                    <div class="login-logo">
                        <img src="{{ asset('assets/admin/img/logo.png') }}" alt="Logo">
                    </div>
                    <div class="login-userheading">
                        <h3>Tạo tài khoản</h3>
                        <h4>Vui lòng điền thông tin đăng ký</h4>
                    </div>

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

                    {{-- Form đăng ký --}}
                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="form-login">
                            <label>Họ và tên</label>
                            <div class="form-addons">
                                <input type="text" name="name" placeholder="Nhập họ và tên" value="{{ old('name') }}" required autofocus>
                                <img src="{{ asset('assets/admin/img/icons/users1.svg') }}" alt="icon">
                            </div>
                        </div>

                        <div class="form-login">
                            <label>Email</label>
                            <div class="form-addons">
                                <input type="email" name="email" placeholder="Nhập địa chỉ email" value="{{ old('email') }}" required>
                                <img src="{{ asset('assets/admin/img/icons/mail.svg') }}" alt="icon">
                            </div>
                        </div>

                        <div class="form-login">
                            <label>Mật khẩu</label>
                            <div class="pass-group">
                                <input type="password" class="pass-input" name="password" placeholder="Nhập mật khẩu" required>
                                <span class="fas toggle-password fa-eye-slash"></span>
                            </div>
                        </div>

                        <div class="form-login">
                            <label>Xác nhận mật khẩu</label>
                            <div class="pass-group">
                                <input type="password" class="pass-input" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>
                                <span class="fas toggle-password fa-eye-slash"></span>
                            </div>
                        </div>

                        <div class="form-login">
                            <label>Số điện thoại (tuỳ chọn)</label>
                            <div class="form-addons">
                                <input type="tel" name="phone_number" placeholder="Nhập số điện thoại" value="{{ old('phone_number') }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Giới tính (tuỳ chọn)</label>
                            <div class="form-addons">
                                <select name="gender">
                                    <option value="">Chọn giới tính</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Nam</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Nữ</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Khác</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-login">
                            <label>Ngày sinh (tuỳ chọn)</label>
                            <div class="form-addons">
                                <input type="date" name="birthday" value="{{ old('birthday') }}">
                            </div>
                        </div>

                        <div class="form-login">
                            <button type="submit" class="btn btn-login">Đăng ký</button>
                        </div>
                    </form>

                    <div class="signinform text-center">
                        <h4>Đã có tài khoản? <a href="{{ route('login') }}" class="hover-a">Đăng nhập ngay</a></h4>
                    </div>

                    <div class="form-setlogin">
                        <h4>Hoặc đăng ký bằng</h4>
                    </div>

                    <div class="form-sociallink">
                        <ul>
                            <li>
                                <a href="javascript:void(0);">
                                    <img src="{{ asset('assets/admin/img/icons/google.png') }}" class="me-2" alt="Google">
                                    Đăng ký với Google
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                    <img src="{{ asset('assets/admin/img/icons/facebook.png') }}" class="me-2" alt="Facebook">
                                    Đăng ký với Facebook
                                </a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

            <div class="login-img">
                <img src="{{ asset('assets/admin/img/login.jpg') }}" alt="Ảnh đăng ký">
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/admin/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/feather.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/script.js') }}"></script>

</body>
</html>
