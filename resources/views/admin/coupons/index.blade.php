@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Danh sách mã giảm giá</h4>
            <h6>Quản lý & xem mã giảm giá</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-added">
                <img src="{{ asset('assets/admin/img/icons/plus.svg') }}" class="me-2" alt="img">
                Thêm mã giảm giá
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

            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tiêu đề</th>
                            <th>Giảm</th>
                            <th>Giới hạn/Đã dùng</th>
                            <th>Nhóm</th>
                            <th>Hạn dùng</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                        <tr>
                            <td>{{ $coupon->code }}</td>
                            <td>{{ $coupon->title }}</td>
                            <td>
                                @if($coupon->discount_type == 'percent')
                                {{ $coupon->discount_value }}%
                                @else
                                {{ number_format($coupon->discount_value, 0, ',', '.') }} ₫
                                @endif
                            </td>
                            <td>{{ $coupon->usage_count }} / {{ $coupon->usage_limit }}</td>
                            <td>
                                @foreach($coupon->user_group as $group)
                                @php
                                $colors = [
                                'guest' => 'bg-warning',
                                'member' => 'bg-success',
                                'vip' => 'bg-danger',
                                ];
                                @endphp
                                <span class="badge {{ $colors[$group] ?? 'bg-secondary' }} me-1">
                                    {{ ucfirst($group) }}
                                </span>
                                @endforeach
                            </td>
                            <td>
                                @if($coupon->is_expired)
                                {{ optional($coupon->start_date)->format('d/m/Y') }} – {{ optional($coupon->end_date)->format('d/m/Y') }}
                                @else
                                Vĩnh viễn
                                @endif
                            </td>
                            <td>
                                @if($coupon->is_active)
                                <span class="badges bg-lightgreen">Kích hoạt</span>
                                @else
                                <span class="badges bg-lightyellow">Tắt</span>
                                @endif
                            </td>
                            <td>{{ $coupon->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="me-3">
                                    <img src="{{ asset('assets/admin/img/icons/edit.svg') }}" alt="Sửa">
                                </a>
                                <button type="button"
                                    class="confirm-text btn btn-link p-0"
                                    data-url="{{ route('admin.coupons.destroy', $coupon->id) }}"
                                    data-id="{{ $coupon->id }}">
                                    <img src="{{ asset('assets/admin/img/icons/delete.svg') }}" alt="Xóa">
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center"><em>Chưa có mã giảm giá nào.</em></td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
