<!-- Left Panel -->
<aside id="left-panel" class="left-panel">
    <nav class="navbar navbar-expand-sm navbar-default">
        <div id="main-menu" class="main-menu collapse navbar-collapse">
            <ul class="nav navbar-nav">
                
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : 'inactive' }}">
                    <a href="{{route('admin.dashboard')}}"><img src="{{asset('icon/dashboard.png')}}"> Dashboard</a>
                </li>

                <li class="{{ request()->routeIs('user.list') ? 'active' : 'inactive' }}">
                    <a href="{{route('user.list')}}"><img src="{{asset('icon/user-list.png')}}"> User</a>
                </li>

                <li class="{{ request()->routeIs('astrologer.list') ? 'active' : 'inactive' }}">
                    <a href="{{route('astrologer.list')}}"><img src="{{asset('icon/astrologer-list.png')}}"> Astrologer</a>
                </li>

                
                <li class="menu-item-has-children dropdown {{ request()->routeIs('admin.session', 'admin.pending.session') ? 'active' : 'inactive' }}">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
                        <img src="{{asset('icon/session.png')}}"> Sessions</a>
                    <ul class="sub-menu children dropdown-menu">
                        <li> <a href="{{route('admin.session')}}"><img src="{{asset('icon/sub-category.png')}}"> Sessions </a></li>
                        <li> <a href="{{route('admin.pending.session')}}"><img src="{{asset('icon/sub-category.png')}}"> Pending Sessions </a></li>
                    </ul>
                </li>

                <li class="menu-item-has-children dropdown {{ request()->routeIs('remedies.*','availability.remedies.booking') ? 'active' : 'inactive' }}">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <img src="{{asset('icon/online-puja.png')}}"> Online Puja </a>
                    <ul class="sub-menu children dropdown-menu">
                        <li><a href="{{ route('remedies.index') }}"><img src="{{asset('icon/sub-category.png')}}">Remedies </a></li>
                        <li><a href="{{ route('remedies.dates.add') }}"><img src="{{asset('icon/sub-category.png')}}">Puja Dates</a></li>
                        <li><a href="{{ route('remedies.booking') }}"><img src="{{asset('icon/sub-category.png')}}">Booking Puja </a></li>
                        <li><a href="{{ route('availability.remedies.booking') }}"><img src="{{asset('icon/sub-category.png')}}">Availabilities & Booking </a></li>
                    </ul>
                </li>
                         
                <li class="{{ request()->routeIs('transaction.index') ? 'active' : 'inactive' }}">
                    <a href="{{route('transaction.index')}}"><img src="{{asset('icon/transactions.png')}}"> Transactions</a>
                </li>

                <li class="{{ request()->routeIs('withdrawal.list') ? 'active' : 'inactive' }}">
                    <a href="{{route('withdrawal.list')}}"><img src="{{asset('icon/withdrawn.png')}}"> Withdrawals</a>
                </li>


                <li class="menu-item-has-children dropdown {{ request()->routeIs('store-variation-type.index','store-variation-attributes.index','store-category.index','store-product.index','orders') ? 'active' : 'inactive' }}">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <img src="{{asset('icon/astro-store.png')}}"> Store </a>
                    <ul class="sub-menu children dropdown-menu">
                        <li><a href="{{ route('store-variation-type.index') }}"><img src="{{asset('icon/sub-category.png')}}">Variation Type </a></li>
                        <li><a href="{{ route('store-variation-attributes.index') }}"><img src="{{asset('icon/sub-category.png')}}">Variation Attribute </a></li>
                        <li><a href="{{ route('store-category.index') }}"><img src="{{asset('icon/sub-category.png')}}"></i>Category </a></li>
                        <li><a href="{{ route('store-product.index') }}"><img src="{{asset('icon/sub-category.png')}}">Product </a></li>
                        <li><a href="{{ route('orders') }}"><img src="{{asset('icon/sub-category.png')}}">Orders List</a></li>
                    </ul>
                </li>

                <li class="{{ request()->routeIs('specialization.list') ? 'active' : 'inactive' }}">
                    <a href="{{ route('specialization.list') }}"><img src="{{asset('icon/specialization.png')}}"> Specialization</a>
                </li>

                <li class="{{ request()->routeIs('government.proof.list') ? 'active' : 'inactive' }}">
                    <a href="{{ route('government.proof.list') }}"><img src="{{asset('icon/government-proof.png')}}"> Government proof</a>
                </li>

                <li class="{{ request()->routeIs('address.proof.list') ? 'active' : 'inactive' }}">
                    <a href="{{ route('address.proof.list') }}"><img src="{{asset('icon/address-proof.png')}}"> Address proof</a>
                </li>

                <li class="{{ request()->routeIs('year-of-exprience.list') ? 'active' : 'inactive' }}">
                    <a href="{{ route('year-of-exprience.list') }}"><img src="{{asset('icon/year-of-experience.png')}}"> Year of exprience</a>
                </li>

                <li class="{{ request()->routeIs('lang.list') ? 'active' : 'inactive' }}">
                    <a href="{{ route('lang.list') }}"><img src="{{asset('icon/language.png')}}"> Languages</a>
                </li>

                <li class="{{ request()->routeIs('recharge.package.list') ? 'active' : 'inactive' }}"">
                    <a href="{{ route('recharge.package.list') }}"><img src="{{asset('icon/recharge.png')}}"> Recharge Packages</a>
                </li>

                <li class="{{ request()->routeIs('feedback.index') ? 'active' : 'inactive' }}">
                    <a href="{{ route('feedback.index') }}"><img src="{{asset('icon/feedback.png')}}"> Feedback</a>
                </li>

                <li class="{{ request()->routeIs('course') ? 'active' : 'inactive' }}">
                    <a href="{{ route('course.index') }}"><img src="{{asset('icon/feedback.png')}}"> Course</a>
                </li>
             
                <li class="menu-item-has-children dropdown {{ request()->routeIs('platform.fees.add') ? 'active' : 'inactive' }}">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <img src="{{asset('icon/setting.png')}}"> Setting</a>
                    <ul class="sub-menu children dropdown-menu">
                        {{-- <li><img src="{{asset('icon/specialization.png')}}"><a href="{{ route('specialization.list') }}"> Specialization</a></li> --}}
                        {{-- <li><img src="{{asset('icon/government-proof.png')}}"><a href="{{ route('government.proof.list') }}"> Government proof</a></li> --}}
                        {{-- <li><img src="{{asset('icon/address-proof.png')}}"><a href="{{ route('address.proof.list') }}"> Address proof</a></li> --}}
                        {{-- <li><img src="{{asset('icon/year-of-experience.png')}}"><a href="{{ route('year-of-exprience.list') }}"> Year of exprience</a></li> --}}
                        {{-- <li><img src="{{asset('icon/year-of-experience.png')}}"><a href="{{ route('lang.list') }}"> Languages</a></li> --}}
                        {{-- <li><img src="{{asset('icon/year-of-experience.png')}}"><a href="{{ route('feedback.index') }}"> Feedback</a></li> --}}
                        {{-- <li><img src="{{asset('icon/recharge.png')}}"/><a href="{{ route('recharge.package.list') }}">Recharge Packages</a></li> --}}
                        <li><a href="{{ route('platform.fees.add') }}"><img src="{{asset('icon/sub-category.png')}}"> Platform Settings</a></li>
                    </ul>
                </li>
              
                

            </ul> 
        </div><!-- /.navbar-collapse -->

    </nav>
</aside>