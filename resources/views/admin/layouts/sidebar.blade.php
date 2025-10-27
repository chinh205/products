<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="active">
                    <a href="{{ route('admin.dashboard') }}">
                        <img src="{{ asset('assets/admin/img/icons/dashboard.svg') }}" alt="img">
                        <span> Bảng điều khiển </span>
                    </a>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('assets/admin/img/icons/purchase1.svg') }}" alt="img">
                        <span> Danh mục </span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('admin.categories.index') }}">Danh sách danh mục</a></li>
                        <li><a href="{{ route('admin.categories.create') }}">Thêm danh mục</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('assets/admin/img/icons/product.svg') }}" alt="img">
                        <span> Sản phẩm</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('admin.products.index') }}">Danh sách sản phẩm</a></li>
                        <li><a href="{{ route('admin.products.create') }}">Thêm sản phẩm</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><i data-feather="layers"></i><span> Thuộc tính</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('admin.attributes.index') }}">Danh sách thuộc tính</a></li>
                        <li><a href="{{ route('admin.attributes.create') }}">Thêm thuộc tính</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('assets/admin/img/icons/expense1.svg') }}" class="me-2" alt="icon">
                        <span>Khuyến mại</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('admin.coupons.index') }}">Danh sách khuyến mại</a></li>
                        <li><a href="{{ route('admin.coupons.create') }}">Thêm khuyến mại</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('assets/admin/img/icons/users1.svg') }}" alt="img">
                        <span>Người dùng</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('admin.users.index') }}">Danh sách người dùng</a></li>
                        <li><a href="{{ route('admin.users.create') }}">Người dùng mới</a></li>
                        <li><a href="{{ route('admin.users.locked') }}">Danh sách người dùng bị khóa</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);"><i data-feather="award"></i><span> Thương hiệu </span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('admin.brands.index') }}">Danh sách thương hiệu</a></li>
                        <li><a href="{{ route('admin.brands.create') }}">Thêm thương hiệu</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><i data-feather="file"></i>
                        <span>Bình luận</span>
                        <span class="menu-arrow "></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('admin.comments.index') }}">Danh sách bình luận</a></li>
                        <li><a href="{{ route('admin.comments.replies.index') }}">Phản hồi bình luận</a></li>
                    </ul>
                </li>
                <!-- thêm các trang khác vào đây -->

            </ul>
        </div>
    </div>
</div>
