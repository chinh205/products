@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Danh sách phản hồi bình luận</h4>
            <h6>Quản lý phản hồi sản phẩm</h6>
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
                            <th>Bình luận gốc</th>
                            <th>Người trả lời</th>
                            <th>Người được trả lời</th>
                            <th>Nội dung</th>
                            <th>Ngày tạo</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($replies as $reply)
                        <tr>
                            {{-- Sản phẩm + ảnh --}}
                            <td class="productimgname d-flex align-items-center">
                                <a href="javascript:void(0);" class="product-img me-2">
                                    @if(optional($reply->comment->product)->thumbnail)
                                        <img src="{{ asset('storage/' . $reply->comment->product->thumbnail) }}" alt="product" width="40" height="40" style="object-fit:cover;border-radius:4px;">
                                    @else
                                        <img src="{{ asset('assets/admin/img/product/no-image.png') }}" alt="product" width="40" height="40" style="object-fit:cover;border-radius:4px;">
                                    @endif
                                </a>
                                <span>{{ optional($reply->comment->product)->name ?? '–' }}</span>
                            </td>

                            {{-- Nội dung bình luận gốc --}}
                            <td>{{ Str::limit($reply->comment->content, 50) ?? 'Không tìm thấy bình luận' }}</td>

                            {{-- Người trả lời --}}
                            <td>{{ optional($reply->user)->name ?? '–' }}</td>

                            {{-- Người được trả lời --}}
                            <td>{{ optional($reply->replyUser)->name ?? '–' }}</td>

                            {{-- Nội dung trả lời --}}
                            <td>{{ Str::limit($reply->content, 50) }}</td>

                            {{-- Ngày tạo --}}
                            <td>{{ $reply->created_at->format('d/m/Y') }}</td>

                            {{-- Trạng thái + Toggle --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <form action="{{ route('admin.comments.toggleReply', $reply->id) }}" method="POST" class="me-3">
                                        @csrf
                                        @method('PATCH')
                                        <div class="status-toggle d-flex align-items-center">
                                            <input type="checkbox"
                                                id="reply{{ $reply->id }}"
                                                name="is_active"
                                                class="check"
                                                onchange="this.form.submit()"
                                                {{ $reply->is_active ? 'checked' : '' }}>
                                            <label for="reply{{ $reply->id }}" class="checktoggle ms-1"></label>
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
