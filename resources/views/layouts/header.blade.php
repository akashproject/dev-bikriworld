    <div class="topbar">
      <div class="container-topbar">
        <div class="menu-topbar-left d-none d-xl-block">
          <ul class="nav-small">
            <li><a class="font-xs" href="page-about-us.html">About Us</a></li>
            <li><a class="font-xs" href="page-careers.html">Careers</a></li>
            <li><a class="font-xs" href="page-register.html">Open a shop</a></li>
          </ul>
        </div>
        <div class="menu-topbar-right"><span class="font-xs color-brand-3">Need help? Call Us:</span><span class="font-sm-bold color-success"> + 1800 900</span>
        </div>
      </div>
    </div>
    <header class="header sticky-bar">
      <div class="container">
        <div class="main-header">
          <div class="header-left">
            <div class="header-logo">
              <a class="d-flex" href="{{ route('website') }}"><img alt="Bikri World" src="{{ url('assets/logo.webp') }}"></a>
            </div>
            <div class="header-search">
              <div class="box-header-search">
                <form class="form-search" method="post" action="#">
                  <div class="box-category">
                    <select class="select-active select2-hidden-accessible">
                      <option>All categories</option>
                      <option value="Computers Accessories">Computers Accessories</option>
                      <option value="Cell Phones">Cell Phones</option>
                      <option value="Gaming Gatgets">Gaming Gatgets</option>
                      <option value="Smart watches">Smart watches</option>
                      <option value="Wired Headphone">Wired Headphone</option>
                      <option value="Mouse &amp; Keyboard">Mouse Keyboard</option>
                      <option value="Headphone">Headphone</option>
                      <option value="Bluetooth devices">Bluetooth devices</option>
                      <option value="Cloud Software">Cloud Software</option>
                    </select>
                  </div>
                  <div class="box-keysearch">
                    <input class="form-control font-xs" type="text" value="" placeholder="Search for items">
                  </div>
                </form>
              </div>
            </div>
            <div class="header-nav">
              <nav class="nav-main-menu d-none d-xl-block">
                <ul class="main-menu">
                  <li class="has-children"> 
                    <a href="javascript:void(0)"> Sell Mobile </a>
                    <ul class="sub-menu two-col">
                      @foreach(getBrands(1,5) as $brand)
                      <li> <a href="{{ route('devices',$brand->slug) }}"> {{ $brand->name }}</a></li>
                      @endforeach
                      <li> <a href="{{ route('sell-select-brands','mobile') }}"> More </a></li>
                    </ul>
                  </li>
                  <li class="has-children" > 
                    <a href="javascript:void(0)"> Sell Devices </a>
                    <ul class="sub-menu two-col">
                      @foreach(getCategories() as $category)
                      <li> <a href="{{ route('sell-category-detail',$category->slug) }}"> {{ $category->name }} </a> </li>
                      @endforeach
                    </ul>
                  </li>
                  <li> <a href="/products"> Buy Refurbished Item</a></li>
                </ul>
              </nav>
            </div>
            <div class="header-shop">
              <div class="d-inline-block box-dropdown-cart">
                <a class="font-lg icon-list icon-cart" href="{{ route('page','cart') }}">
                  <span>  </span>
                  @if($cartItems != null)
                  <span class="number-item font-xs" >
                    {{ count($cartItems) }}
                  </span>
                  @endif
                </a>
              </div>
              @if(!Auth::user())
              <a class="btn btn-success btn-small open-login-register-modal mr-10 d-xs-none" href="#open-login-register-modal">Login</a>
              @else
              <div class="d-inline-block box-dropdown-cart">
                <span class="font-lg icon-list icon-account">
                  <span>{{ Auth::user()->name }}</span>
                </span>
                <div class="dropdown-account">
                  <ul>
                    <li><a href="{{ route('dashboard') }}" >Dashboard </a></li>
                    <li>
                      <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Sign out</a>
                      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                      </form>
                    </li>
                  </ul>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </header>
    <div class="mobile-header-active mobile-header-wrapper-style perfect-scrollbar">
      <div class="mobile-header-wrapper-inner">
        <div class="mobile-header-content-area">
          <div class="mobile-logo"><a class="d-flex" href="{{ route('website') }}"><img alt="Ecom" src="{{ url('assets/logo.webp') }}"></a></div>
          <div class="perfect-scroll">
            <div class="mobile-menu-wrap mobile-header-border">
              <nav class="mt-15">
                <ul class="mobile-menu font-heading">
                  <li> <a href="{{ route('page','about-us') }}"> About Us</a></li>
                  <li> <a href="{{ route('page','franchise') }}"> Become a Partner</a></li>
                  <li> <a href="{{ route('page','contact-us') }}"> Contact Us</a></li>
                </ul>
              </nav>
            </div>
            <div class="mobile-banner">
              <div class="bg-5 block-iphone"><span class="color-brand-3 font-sm-lh32">Starting from $899</span>
                <h3 class="font-xl mb-10">iPhone 12 Pro 128Gb</h3>
                <p class="font-base color-brand-3 mb-10">Special Sale</p><a class="btn btn-arrow" href="shop-grid.html">learn more</a>
              </div>
            </div>
            <div class="site-copyright color-gray-400 mt-30">Copyright 2022 &copy; Ecom - Marketplace Template.<br>Designed by<a href="http://alithemes.com" target="_blank">&nbsp; AliThemes</a></div>
          </div>
        </div>
      </div>
    </div>
