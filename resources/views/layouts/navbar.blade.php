<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark	">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>
    <div>
        <h6 class="top-time"> Welcome back, {{ Auth::user()->name }} </h6>
        <span style="font-weight: 400; font-size: 16.8194px; line-height: 23px;color: #FFFFFF;">{!! welcome_msg() !!}</span>
    </div>
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="fas fa-search"></i>
            </a>
            <div class="navbar-search-block">
                <form class="form-inline">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" placeholder="Search"
                            aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        <li class="nav-item dropdown">
            {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex"> --}}
            <a class="user-panel mt-3 pb-3 mb-3 d-flex nav-link" data-toggle="dropdown" href="#">
                <div class="image">
                    @if (isset(Auth::user()->pic))
                        <img src="{{asset('uploads/user/images/'.Auth::user()->pic)}}"
                        class="img-circle elevation-2" alt="User Image">
                    @else
                        <img src="{{asset('viewly_assets/dist/img/user-default.png')}}"
                            class="img-circle elevation-2" alt="User Image">
                    @endif
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                {{-- <span class="dropdown-item dropdown-header">{{ Auth::user()->name }} - Role # {{ Auth::user()->roles[0]->name }}</span> --}}
                <span class="dropdown-item dropdown-header">{{ Auth::user()->name }}</span>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-center" class="dropdown-item" href="{{ url('view-profile') }}">
                    <i class="fas fa-user-cog mr-2"></i>
                    Settings
                </a>
                <a href="#" class="dropdown-item text-center" class="dropdown-item"
                    href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                    <i class="fa fa-sign-out-alt mr-2"></i>
                    {{ __('Logout') }}
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

                {{-- <div class="dropdown-divider"></div> --}}
            </div>
            {{-- </div> --}}
        </li>
    </ul>
</nav>
<!-- /.navbar -->
