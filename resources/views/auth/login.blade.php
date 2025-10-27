<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>Đăng nhập - Pos admin template</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/admin/img/favicon.jpg') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">
</head>
<body class="account-page">

<div class="main-wrapper">
    <div class="account-content">
        <div class="login-wrapper">
            <div class="login-content">
                <div class="login-userset">
                    <div class="login-logo">
                        <img src="{{ asset('assets/admin/img/logo.png') }}" alt="img">
                    </div>
                    <div class="login-userheading">
                        <h3>Đăng nhập</h3>
                        <h4>Vui lòng đăng nhập vào tài khoản của bạn</h4>
                    </div>

                    {{-- Hiển thị thông báo thành công --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Hiển thị thông báo lỗi --}}
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Hiển thị lỗi validate --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="form-login">
                            <label>Email</label>
                            <div class="form-addons">
                                <input type="email" name="email" placeholder="Nhập địa chỉ email" value="{{ old('email') }}" required autofocus>
                                <img src="{{ asset('assets/admin/img/icons/mail.svg') }}" alt="img">
                            </div>
                        </div>

                        <div class="form-login">
                            <label>Mật khẩu</label>
                            <div class="pass-group">
                                <input type="password" name="password" class="pass-input" placeholder="Nhập mật khẩu" required>
                                <span class="fas toggle-password fa-eye-slash"></span>
                            </div>
                        </div>

                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    Ghi nhớ đăng nhập
                                </label>
                            </div>
                            <div class="alreadyuser">
                                <h4><a href="javascript:void(0);" class="hover-a">Quên mật khẩu?</a></h4>
                            </div>
                        </div>

                        <div class="form-login">
                            <button type="submit" class="btn btn-login w-100">Đăng nhập</button>
                        </div>
                    </form>

                    <div class="signinform text-center">
                        <h4>Chưa có tài khoản? <a href="{{ route('register') }}" class="hover-a">Đăng ký ngay</a></h4>
                    </div>

                    <div class="form-setlogin">
                        <h4>Hoặc đăng nhập với</h4>
                    </div>

                    <div class="form-sociallink">
                        <ul>
                            <li>
                                <a href="javascript:void(0);">
                                    <img src="{{ asset('assets/admin/img/icons/google.png') }}" class="me-2" alt="google">
                                    Đăng nhập bằng Google
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                    <img src="{{ asset('assets/admin/img/icons/facebook.png') }}" class="me-2" alt="facebook">
                                    Đăng nhập bằng Facebook
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="login-img">
                <img src="{{ asset('assets/admin/img/login.jpg') }}" alt="img">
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
