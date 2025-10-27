@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Danh sách người dùng</h4>
            <h6>Quản lý người dùng</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('admin.users.create') }}" class="btn btn-added">
                <img src="{{ asset('assets/admin/img/icons/plus.svg') }}" alt="img" class="me-2">Thêm người dùng
            </a>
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
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất PDF"><img src="{{ asset('assets/admin/img/icons/pdf.svg') }}" alt="img"></a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Xuất Excel"><img src="{{ asset('assets/admin/img/icons/excel.svg') }}" alt="img"></a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="In danh sách"><img src="{{ asset('assets/admin/img/icons/printer.svg') }}" alt="img"></a>
                        </li>
                    </ul>
                </div>
            </div>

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
                            <th>Trạng thái</th>
                            <th>Điểm thưởng</th>
                            <th>Xác thực Email</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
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
                            <td><span class="badge bg-{{ $user->role=='admin' ? 'danger' : 'primary' }}">{{ ucfirst($user->role) }}</span></td>
                            <td>
                                <div class="status-toggle d-flex justify-content-between align-items-center">
                                    <input type="checkbox" id="user{{ $user->id }}" class="check" {{ $user->status=='active' ? 'checked' : '' }} disabled>
                                    <label for="user{{ $user->id }}" class="checktoggle">checkbox</label>
                                </div>
                            </td>
                            <td>{{ $user->loyalty_points }}</td>
                            <td>
                                @if($user->email_verified_at)
                                <span class="text-success">Đã xác thực</span>
                                @else
                                <span class="text-danger">Chưa xác thực</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                {{-- Sửa --}}
                                <a href="{{ route('admin.users.edit', $user->id) }}">
                                    <img src="{{ asset('assets/admin/img/icons/edit.svg') }}" alt="img" title="Chỉnh sửa">
                                </a>

                                @if($user->status == 'active')
                                {{-- Nút Khóa --}}
                                <a href="{{ route('admin.users.lock.form', $user->id) }}" class="btn btn-sm btn-warning" title="Khóa tài khoản">
                                    <i class="fa fa-lock"></i>
                                </a>
                                @else
                                {{-- Nút Mở khóa --}}
                                <form action="{{ route('admin.users.unlock', $user->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn mở khóa tài khoản này?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success" title="Mở khóa tài khoản">
                                        <i class="fa fa-unlock"></i>
                                    </button>
                                </form>
                                @endif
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
