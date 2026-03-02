<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

    <!-- title -->
    <title>Omar - Store</title>


    <!-- favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/omars.png') }}">
    <!-- google font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!-- bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <!-- owl carousel -->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
    <!-- magnific popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <!-- animate css -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!-- mean menu css -->
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
    <!-- main style -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <!-- responsive -->
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

</head>


<body>
<style>
       /* زر تابع طلبك */
    .floating-track-btn {
    position: fixed;
    bottom: 25px;
    right: 25px; /* لليمين */
    background-color: #f28123;
    color: #fff;
    padding:7px 24px;
    border-radius: 50px;
    font-size: 16px;
    font-weight: bold;
    z-index: 9999;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.25s ease-in-out;
    animation: pulseAnim 1.8s infinite;
}

.floating-track-btn i {
    font-size: 18px;
}

.floating-track-btn:hover {
    transform: scale(1.07);
    background-color: #e57a00;
    color:#eee;
}

/* أنيميشن */
@keyframes pulseAnim {
    0% { box-shadow: 0 0 0 0 rgba(255,140,0,0.6); }
    70% { box-shadow: 0 0 0 18px rgba(255,140,0,0); }
    100% { box-shadow: 0 0 0 0 rgba(255,140,0,0); }
}
/* الإنتهاء من زر تابع طلبك */

</style>
    <!--PreLoader-->
    <div class="loader ">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->

    <!-- header -->
    <div class="top-header-area" id="sticker">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-sm-12 text-center">
                    <div class="main-menu-wrap">
                        <!-- logo -->
                        <div class="site-logo">
                            <a href="/">
                                <img src="{{ asset('assets/img/logo1.png') }}" alt="">
                            </a>
                        </div>
                        <!-- logo -->
                        <!-- menu start -->
                        <nav class="main-menu"dir="rtl">
                            <ul>
                                {{--  Start Login  --}}
                                <li class ="login-menu no-hover-effects">
                                    <div class="mobile-hide user-account-section">
                                        @auth
                                            <!-- المستخدم مسجل دخول -->
                                            <a class="nav-link dropdown-toggle user-profile-menu position-relative no-hover-effects"
                                                href="#" id="userDropdown" role="button" data-bs-toggle="dropdown"
                                                style="display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none;">
                                                <div class="user-avatar"
                                                    style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #edb8f3 0%, #F28123 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px;">
                                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                                </div>
                                                <span class="user-name"
                                                    style="color: #fff; font-weight: 600;">{{ Auth::user()->name }}</span>
                                            </a>
                                            <ul class="sub-menu user-dropdown" aria-labelledby="userDropdown"
                                                style="min-width: 200px;display:">
                                                <li class="dropdown-header"
                                                    style="padding: 10px 15px; background: #f8f9fa; border-bottom: 1px solid #eee; direction: rtl; text-align: right;">
                                                    <div style="font-weight: bold; color: #333;">مرحباً،
                                                        {{ Auth::user()->name }}</div>
                                                    <small
                                                        style="color: #666; font-size: 12px;">{{ Auth::user()->email }}</small>
                                                </li>
                                                <li><a class="dropdown-item" href="/profile"
                                                        style="display: flex;border-radius: 15px; align-items: center; gap: 8px;">
                                                        <i class="fas fa-user-circle"></i>الملف الشخصي
                                                    </a></li>
                                                <li><a class="dropdown-item" href="/orders"
                                                        style="display: flex;border-radius: 15px; align-items: center; gap: 8px;">
                                                        <i class="fas fa-shopping-bag"></i>طلباتي
                                                    </a></li>
                                                <li><a class="dropdown-item" href="/wishlist"
                                                        style="display: flex;border-radius: 15px; align-items: center; gap: 8px;">
                                                        <i class="fas fa-heart"></i>المفضلة
                                                    </a></li>

                                                <li>
                                                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item logout-btn"
                                                            style="display: flex; align-items: center; gap: 8px; width: 100%;border-radius: 15px; text-align: right; color: #dc3545;">
                                                            <i class="fas fa-sign-out-alt"></i>تسجيل الخروج
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        @else
                                            <!-- المستخدم غير مسجل -->
                                            <a class="nav-link dropdown-toggle guest-menu position-relative no-hover-effects"
                                                href="#" id="guestDropdown" role="button" data-bs-toggle="dropdown"
                                                style="display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none;">
                                                <div class="guest-icon"
                                                    style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #edb8f3 0%, #F28123 100%); display: flex; align-items: center; justify-content: center; color: white;">
                                                    <i class="fas fa-user" style="font-size: 14px;"></i>
                                                </div>
                                                <span style="color: #fff; font-weight: 600;">حسابي</span>
                                            </a>
                                            <ul class="sub-menu guest-dropdown" aria-labelledby="guestDropdown"
                                                style="min-width: 100%; overflow: hidden; display: flex; align-items: center !important; justify-content: center;flex-wrap: wrap;">
                                                <li class="dropdown-header"
                                                    style="padding: 10px 39px; background: #f8f9fa; border-radius: 10px; border-bottom: 1px solid #eee; direction: rtl; text-align: right;">
                                                    <div style="font-weight: bold; color: #000000;">مرحباً بك!</div>
                                                    <small style="color: #666; font-size: 12px;">سجل دخول للاستفادة من
                                                        المميزات</small>
                                                </li>
                                                <li><a class="dropdown-item login-option" href="{{ route('login') }}"
                                                        style="display: flex; border-radius: 10px;padding: 8px 58px; align-items: center; gap: 8px; color: #28a745;">
                                                        <i class="fas fa-sign-in-alt"></i>تسجيل الدخول
                                                    </a></li>
                                                <li><a class="dropdown-item register-option"
                                                        href="{{ route('register') }}"
                                                        style="display: flex; border-radius: 10px;padding: 8px 58px; align-items: center; gap: 8px; color: #007bff;">
                                                        <i class="fas fa-user-plus"></i>مستخدم جديد
                                                    </a></li>

                                            </ul>
                                        @endauth
                                    </div>
                                </li>
                                {{--  End Login  --}}
                                <li class="{{ request()->is('/') ? 'current-list-item' : '' }}">
                                    <a href="/">الرئيسية</a>
                                </li>
                                <li class="{{ request()->is('product') ? 'current-list-item' : '' }}">
                                    <a href="{{ route('prods') }}">المنتجات</a>
                                </li>
                                <li class="{{ request()->is('category') ? 'current-list-item' : '' }}">
                                    <a href="{{ route('cats') }}">الأقسام</a>
                                </li>
                                <li class="{{ request()->is('reviews') ? 'current-list-item' : '' }}">
                                    <a href="/reviews"> أراء العملاء </a>
                                </li>
                                <li><a href="/">من نحن</a></li>
                                <li>

                                    <div class="header-icons">
                                      <a class="shopping-cart position-relative" href="/cart" title="عربة التسوق" style="color: #fff; text-decoration: none;">
    <i class="fas fa-shopping-cart"></i>

    <!-- عداد المنتجات - يظهر فقط للمستخدمين المسجلين -->
    @auth
        @php
            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
        @endphp
        @if($cartCount > 0)
            <span class="cart-badge" style="
                position: absolute;
                top: 0px;
                right: 0px;
                background: linear-gradient(135deg, #f28123, #f28123);
                color: white;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                font-size: 11px;
                font-weight: bold;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 5px rgba(0,0,0,0.2);
                animation: pulse 1.5s infinite;
            ">
                {{ $cartCount }}
            </span>
        @endif
    @endauth
    <!-- لا نعرض أي شيء للمستخدمين غير المسجلين -->
</a>
                                        {{-- <a class="login-icon" href="{{ route('login') }}">
                                            <i class="fas fa-user"></i>
                                        </a> --}}
                                        <a class="mobile-hide search-bar-icon" href="#"><i
                                                class="fas fa-search"></i></a>
                                    </div>
                                </li>

                            </ul>
                        </nav>
                        <a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
                        <div class="mobile-menu"></div>
                        <!-- menu end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end header -->

    <!-- search area -->
    <div class="search-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="close-btn"><i class="fas fa-window-close"></i></span>
                    <div class="search-bar">
                        <div class="search-bar-tablecell">
                            <h3>البحث فى جميع المنتجات الخاصة بنا</h3>
                            <form action="/search" method="post">
                                @csrf()
                                <input type="text" name="searchkey" placeholder="إبحث عن المنتجات">
                                <button type="submit"> بحث <i class="fas fa-search"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end search area -->

    <!-- home page slider -->
    <div class="homepage-slider">
        <!-- single home slider -->
        <div class="single-homepage-slider homepage-bg-1">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-7 offset-lg-1 offset-xl-0">
                        <div class="hero-text">
                            <div class="hero-text-tablecell">
                                <p class="subtitle">متعة التسوق عبر فروعنا</p>
                                <h1>أحدث صيحات الموضة والتسوق</h1>
                                <div class="hero-btns">
                                    <a href="shop.html" class="boxed-btn">سجل معنى</a>
                                    <a href="contact.html" class="bordered-btn">تواصل معنى</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- single home slider -->
        <div class="single-homepage-slider homepage-bg-2">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 offset-lg-1 text-center">
                        <div class="hero-text">
                            <div class="hero-text-tablecell">
                                <p class="subtitle"> اطلب دلوقتي </p>
                                <h1> توصيل بأقل الأسعار حتى باب المنزل </h1>
                                <div class="hero-btns">
                                    <a href="shop.html" class="boxed-btn">سجل معنى</a>
                                    <a href="contact.html" class="bordered-btn">تواصل معنى </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- single home slider -->
        <div class="single-homepage-slider homepage-bg-3">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 offset-lg-1 text-right">
                        <div class="hero-text">
                            <div class="hero-text-tablecell">
                                <p class="subtitle">عروض يومية على جميع المنتجات</p>
                                <h1>خصومات لا نهائية على جميع المنتجات</h1>
                                <div class="hero-btns">
                                    <a href="shop.html" class="boxed-btn">سجل معنى</a>
                                    <a href="contact.html" class="bordered-btn">تواصل معنى</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end home page slider -->







    @yield('content')




































    <!-- footer -->
    <div class="footer-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box about-widget">
                        <h2 class="widget-title">About us</h2>
                        <p>Ut enim ad minim veniam perspiciatis unde omnis iste natus error sit voluptatem accusantium
                            doloremque laudantium, totam rem aperiam, eaque ipsa quae.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box get-in-touch">
                        <h2 class="widget-title">Get in Touch</h2>
                        <ul>
                            <li>34/8, East Hukupara, Gifirtok, Sadan.</li>
                            <li>support@fruitkha.com</li>
                            <li>+00 111 222 3333</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box pages">
                        <h2 class="widget-title">Pages</h2>
                        <ul>
                            <li><a href="/"> الصفحة الرئيسية </a></li>
                            <li><a href="/product"> المنتجات </a></li>
                            <li><a href="/category "></a> الأقسام </li>
                            <li><a href="/">من نحن</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box subscribe">
                        <h2 class="widget-title">Subscribe</h2>
                        <p>Subscribe to our mailing list to get the latest updates.</p>
                        <form action="index.html">
                            <input type="email" placeholder="Email">
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end footer -->

    <!-- copyright -->
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <p>حقوق الملكية محفوظه لدى موقع &copy; 2025 - <a
                            href="https://www.linkedin.com/in/omar-ebrahem?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app">Omar
                            Ebrahim</a>, All Rights Reserved.<br>
                        Distributed By - <a href="https://themewagon.com/">Themewagon</a>
                    </p>
                </div>
                <div class="col-lg-6 text-right col-md-12">
                    <div class="social-icons">
                        <ul>
                            <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-dribbble"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end copyright -->
{{-- @if($order)
<a href="{{ route('order.confirmation', $order->id) }}" class="floating-track-btn">
    <i class="fas fa-shipping-fast"></i>
    تابع طلبك
</a>
@endif --}}
@if(session('last_order_id') && !request()->routeIs('order.confirmation'))
    <a href="{{ route('order.confirmation', session('last_order_id')) }}"
       class="floating-track-btn"
       style="position:fixed;bottom:25px;right:25px;z-index:9999;background:#ff8c00;color:#fff;padding:12px 16px;border-radius:50px;display:flex;align-items:center;gap:8px;text-decoration:none;box-shadow:0 6px 18px rgba(0,0,0,.2);">
        <i class="fas fa-shipping-fast"></i>
        تتبّع طلبك
    </a>
@endif


    <!-- jquery -->
    <script src="{{ asset('assets/js/jquery-1.11.3.min.js') }}"></script>
    <!-- bootstrap -->
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
    <!-- count down -->
    <script src="{{ asset('assets/js/jquery.countdown.js') }}"></script>
    <!-- isotope -->
    <script src="{{ asset('assets/js/jquery.isotope-3.0.6.min.js') }}"></script>
    <!-- waypoints -->
    <script src="{{ asset('assets/js/waypoints.js') }}"></script>
    <!-- owl carousel -->
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <!-- magnific popup -->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- mean menu -->
    <script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
    <!-- sticker js -->
    <script src="{{ asset('assets/js/sticker.js') }}"></script>
    <!-- main js -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
