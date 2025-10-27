@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Danh sách tài khoản bị khóa</h4>
            <h6>Quản lý tài khoản bị khóa</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('admin.users.index') }}" class="btn btn-added">
                <img src="{{ asset('assets/admin/img/icons/arrow-left.svg') }}" alt="img" class="me-2">Quay lại danh sách
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ảnh đại diện</th>
                            <th>Họ và tên</th>
                            <th>Giới tính</th>
                            <th>Ngày sinh</th>
                            <th>Email</th>
                            <th>SĐT</th>
                            <th>Vai trò</th>
                            <th>Điểm thưởng</th>
                            <th>Trạng thái</th>
                            <th>Xác thực Email</th>
                            <th>Lý do khóa</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>
                                <a href="javascript:void(0);" class="product-img">
                                    @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="avatar" width="40" height="40" style="object-fit: cover; border-radius: 50%;">
                                    @else
                                    <img src="{{ asset('assets/admin/img/customer/default.png') }}" alt="avatar" width="40" height="40" style="object-fit: cover; border-radius: 50%;">
                                    @endif
                                </a>
                            </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->gender == 'male' ? 'Nam' : ($user->gender == 'female' ? 'Nữ' : 'Khác') }}</td>
                            <td>{{ $user->birthday ? \Carbon\Carbon::parse($user->birthday)->format('d/m/Y') : '–' }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone_number }}</td>
                            <td><span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'primary' }}">{{ ucfirst($user->role) }}</span></td>
                            <td>{{ $user->loyalty_points }}</td>
                            <td><span class="badge bg-danger">Đã khóa</span></td>
                            <td>
                                @if($user->email_verified_at)
                                <span class="text-success">Đã xác thực</span>
                                @else
                                <span class="text-danger">Chưa xác thực</span>
                                @endif
                            </td>
                            <td>{{ $user->reason_lock ?? 'Không có' }}</td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <form action="{{ route('admin.users.unlock', $user->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn mở khóa tài khoản này?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success" title="Mở khóa tài khoản">
                                        <i class="fa fa-unlock"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
