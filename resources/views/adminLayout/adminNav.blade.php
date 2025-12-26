<!-- Right Panel -->
<div id="right-panel" class="right-panel">
    <!-- Header-->
    <header id="header" class="header">
        <div class="top-left">
            <div class="navbar-header" style="height: 50px;">
                <a class="navbar-brand" href="./"><img src="{{asset('images/logo.png')}}" alt="Logo"></a>
                <a class="navbar-brand hidden" href="./"><img src="{{asset('images/logo2.png')}}" alt="Logo"></a>
                <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
            </div>
        </div>
        <div class="top-right">
            <div class="header-menu">


                <div class="user-area dropdown float-right">
                    <a href="#" class="dropdown-toggle active" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="user-avatar rounded-circle" src="{{asset('images/admin.jpg')}}" alt="User Avatar">&nbsp;&nbsp;{{ Auth::guard('admin')->user()->user_name }}
                    </a>


                    <div class="user-menu dropdown-menu">

                        <a href="{{ route('admin.logout') }}">Logout</a>
                    </div>
                </div>

            </div>
        </div>
    </header>
    <!-- /#header -->

    <div>
        @yield('admin-page')
    </div>

    <div class="clearfix"></div>
</div>