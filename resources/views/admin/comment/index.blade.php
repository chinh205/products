@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Danh sách bình luận</h4>
            <h6>Quản lý bình luận sản phẩm</h6>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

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
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="pdf"><img src="{{ asset('assets/admin/img/icons/pdf.svg') }}" alt="img"></a></li>
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="excel"><img src="{{ asset('assets/admin/img/icons/excel.svg') }}" alt="img"></a></li>
                        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="print"><img src="{{ asset('assets/admin/img/icons/printer.svg') }}" alt="img"></a></li>
                    </ul>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Người dùng</th>
                            <th>Nội dung</th>
                            <th>Ngày tạo</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comments as $comment)
                        <tr>
                            {{-- Gộp ảnh + tên sản phẩm --}}
                            <td class="productimgname d-flex align-items-center">
                                <a href="javascript:void(0);" class="product-img me-2">
                                    @if(optional($comment->product)->thumbnail)
                                        <img src="{{ asset('storage/' . $comment->product->thumbnail) }}" alt="product" width="40" height="40" style="object-fit:cover;border-radius:4px;">
                                    @else
                                        <img src="{{ asset('assets/admin/img/product/no-image.png') }}" alt="no-image" width="40" height="40" style="object-fit:cover;border-radius:4px;">
                                    @endif
                                </a>
                                <span>{{ optional($comment->product)->name ?? '–' }}</span>
                            </td>

                            <td>{{ optional($comment->user)->name ?? '–' }}</td>
                            <td>{{ Str::limit($comment->content, 50) }}</td>
                            <td>{{ $comment->created_at->format('d/m/Y') }}</td>

                            {{-- Gộp trạng thái + hành động --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    {{-- Toggle hiển thị --}}
                                    <form action="{{ route('admin.comments.toggle', $comment->id) }}" method="POST" class="me-3">
                                        @csrf
                                        @method('PATCH')
                                        <div class="status-toggle d-flex align-items-center">
                                            <input type="checkbox"
                                                   id="comment{{ $comment->id }}"
                                                   name="is_active"
                                                   class="check"
                                                   onchange="this.form.submit()"
                                                   {{ $comment->is_active ? 'checked' : '' }}>
                                            <label for="comment{{ $comment->id }}" class="checktoggle ms-1"></label>
                                        </div>
                                    </form>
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
@endsection
