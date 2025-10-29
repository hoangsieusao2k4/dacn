<header class="header-v4">
    <!-- Header desktop -->
    <div class="container-menu-desktop">
        <!-- Topbar -->
        <div class="top-bar">
            <div class="content-topbar flex-sb-m h-full container">
                <div class="left-top-bar">
                    Free shipping for standard order over $100
                </div>

                <div class="right-top-bar flex-w h-full">
                    <a href="#" class="flex-c-m trans-04 p-lr-25">
                        Help & FAQs
                    </a>

                    <a href="#" class="flex-c-m trans-04 p-lr-25">
                        My Account
                    </a>

                    <a href="#" class="flex-c-m trans-04 p-lr-25">
                        EN
                    </a>

                    <a href="#" class="flex-c-m trans-04 p-lr-25">
                        USD
                    </a>
                </div>
            </div>
        </div>

        <div class="wrap-menu-desktop how-shadow1">
            <nav class="limiter-menu-desktop container">

                <!-- Logo desktop -->
                <a href="{{ route('index') }}" class="logo">
                    <img src="{{ asset('assets/client/cozastore-master/images/icons/logo-01.png') }}" alt="IMG-LOGO">
                </a>

                <!-- Menu desktop -->
                <div class="menu-desktop">
                    <ul class="main-menu">
                        @foreach ($navCategories as $parent)
                            <li>
                                <a
                                    href="{{ route('getProductByCategory.show', ['slug' => $parent->slug]) }}">{{ $parent->name }}</a>
                                @if ($parent->children->count())
                                    <ul class="sub-menu">
                                        @foreach ($parent->children as $child)
                                            <li>
                                                <a
                                                    href="{{ route('getProductByCategory.show', ['slug' => $child->slug]) }}">{{ $child->name }}</a>
                                                @if ($child->children->count())
                                                    <ul class="sub-menu">
                                                        @foreach ($child->children as $grandchild)
                                                            <li><a
                                                                    href="{{ route('getProductByCategory.show', ['slug' => $grandchild->slug]) }}">{{ $grandchild->name }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach

                        <li><a href="#">Giới Thiệu</a></li>
                        <li><a href="#">Liên hệ</a></li>
                    </ul>



                </div>

                <!-- Icon header -->
                <div class="wrap-icon-header flex-w flex-r-m">
                    <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-modal-search">
                        <i class="zmdi zmdi-search"></i>
                    </div>

                    <a class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti "
                        href="{{ route('cart.view') }}">
                        <i class="zmdi zmdi-shopping-cart"></i>
                    </a>

                    <a href="#" class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti"
                        data-notify="0">
                        <i class="zmdi zmdi-favorite-outline"></i>
                    </a>

                    @php
                        $user = Auth::user();
                    @endphp

                    @if (Auth::check())
                        <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 position-relative"
                            style="cursor:pointer;" id="user-avatar-dropdown">
                            <span
                                style="
                                    display: inline-flex;
                                    align-items: center;
                                    justify-content: center;
                                    width: 30px;
                                    height: 30px;
                                    border-radius: 50%;
                                    background: #174c7c;
                                    color: #fff;
                                    font-weight: bold;
                                    font-size: 20px;

        ">
                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                            </span>
                            <div id="dropdown-menu-logout"
                                style="
                                display: none;
                                position: absolute;
                                top: 48px;
                                right: 10;
                                width: 150px;
                                font-size: 14px;

                                background: #fff;
                                border: 1px solid #eee;
                                border-radius: 8px;
                                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                                z-index: 100;
                                padding: 10px 0;
        ">
                                <form method="POST" action="{{ route('logout') }}"
                                    style="margin:0; text-align:center;">
                                    @csrf
                                    <button type="submit"
                                        style="
                    background: none;
                    border: none;
                    font-weight: bold;
                    padding: 8px 16px;


                ">Đăng
                                        xuất</button>
                                </form>
                                <a href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('FormLogin') }}" class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11">
                            <i class="bi bi-person-circle"></i>
                        </a>
                    @endif

                </div>
            </nav>
        </div>
    </div>

    <!-- Header Mobile -->
    <div class="wrap-header-mobile">
        <!-- Logo moblie -->
        <div class="logo-mobile">
            <a href="index.html"><img src="{{ asset('assets/client/cozastore-master/images/icons/logo-01.png') }}"
                    alt="IMG-LOGO"></a>
        </div>

        <!-- Icon header -->
        <div class="wrap-icon-header flex-w flex-r-m m-r-15">
            <div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 js-show-modal-search">
                <i class="zmdi zmdi-search"></i>
            </div>

            <div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti js-show-cart"
                data-notify="2">
                <i class="zmdi zmdi-shopping-cart"></i>
            </div>

            <a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti"
                data-notify="0">
                <i class="zmdi zmdi-favorite-outline"></i>
            </a>
            <a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti"
                data-notify="0">
                <i class="bi bi-person-circle"></i>
            </a>
        </div>

        <!-- Button show menu -->
        <div class="btn-show-menu-mobile hamburger hamburger--squeeze">
            <span class="hamburger-box">
                <span class="hamburger-inner"></span>
            </span>
        </div>
    </div>


    <!-- Menu Mobile -->
    <div class="menu-mobile">
        <ul class="topbar-mobile">
            <li>
                <div class="left-top-bar">
                    Free shipping for standard order over $100
                </div>
            </li>

            <li>
                <div class="right-top-bar flex-w h-full">
                    <a href="#" class="flex-c-m p-lr-10 trans-04">
                        Help & FAQs
                    </a>

                    <a href="#" class="flex-c-m p-lr-10 trans-04">
                        My Account
                    </a>

                    <a href="#" class="flex-c-m p-lr-10 trans-04">
                        EN
                    </a>

                    <a href="#" class="flex-c-m p-lr-10 trans-04">
                        USD
                    </a>
                </div>
            </li>
        </ul>

        <ul class="main-menu-m">
            <li>
                <a href="index.html">Home</a>
                <ul class="sub-menu-m">
                    <li><a href="index.html">Homepage 1</a></li>
                    <li><a href="home-02.html">Homepage 2</a></li>
                    <li><a href="home-03.html">Homepage 3</a></li>
                </ul>
                <span class="arrow-main-menu-m">
                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                </span>
            </li>

            <li>
                <a href="product.html">Shop</a>
            </li>

            <li>
                <a href="shoping-cart.html" class="label1 rs1" data-label1="hot">Features</a>
            </li>

            <li>
                <a href="blog.html">Blog</a>
            </li>

            <li>
                <a href="about.html">About</a>
            </li>

            <li>
                <a href="contact.html">Contact</a>
            </li>
        </ul>
    </div>

    <!-- Modal Search -->
    <div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
        <div class="container-search-header">
            <button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
                <img src="{{ asset('assets/client/cozastore-master/images/icons/icon-close2.png') }}" alt="CLOSE">
            </button>

            <form class="wrap-search-header flex-w p-l-15">
                <button class="flex-c-m trans-04">
                    <i class="zmdi zmdi-search"></i>
                </button>
                <input class="plh3" type="text" name="search" placeholder="Search...">
            </form>
        </div>
    </div>
</header>
