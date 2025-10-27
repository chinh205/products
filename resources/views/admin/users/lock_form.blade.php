@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Khóa tài khoản người dùng</h4>
            <h6>Nhập lý do khóa tài khoản</h6>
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

            <form action="{{ route('admin.users.lock', $user->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="row">
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Người dùng: <strong>{{ $user->name }}</strong></label>
                        </div>
                    </div>

                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Lý do khóa tài khoản <span class="text-danger">*</span></label>
                            <textarea name="reason_lock" class="form-control" rows="3" required>{{ old('reason_lock') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-danger me-2">
                        <i class="fa fa-lock me-1"></i> Xác nhận khóa
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="fa fa-times me-1"></i> Hủy
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
