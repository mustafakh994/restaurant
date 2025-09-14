<div id="sidebarMain">
    <aside class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl navbar-bordered">
        <div class="navbar-vertical-container text-capitalize">
            <div class="navbar-vertical-footer-offset">
                <div class="navbar-brand-wrapper justify-content-between">
                    <!-- Logo -->
                    <a class="navbar-brand" href="{{route('admin.dashboard')}}" aria-label="Front">
                        <img class="navbar-brand-logo" style="object-fit: contain;"
                             src="{{asset('assets/admin/img/160x160/img2.jpg')}}"
                             alt="Logo">
                        <img class="navbar-brand-logo-mini" style="object-fit: contain;"
                             src="{{asset('assets/admin/img/160x160/img2.jpg')}}" alt="Logo">
                    </a>
                    <!-- End Logo -->

                    <!-- Navbar Vertical Toggle -->
                    <button type="button" class="js-navbar-vertical-aside-toggle-invoker navbar-vertical-aside-toggle btn btn-icon btn-xs btn-ghost-dark">
                        <i class="tio-first-page navbar-vertical-aside-toggle-short-align" data-toggle="tooltip" data-placement="right" title="" data-original-title="Collapse"></i>
                        <i class="tio-last-page navbar-vertical-aside-toggle-full-align" data-template="<div class=&quot;tooltip d-none d-sm-block&quot; role=&quot;tooltip&quot;><div class=&quot;arrow&quot;></div><div class=&quot;tooltip-inner&quot;></div></div>" data-toggle="tooltip" data-placement="right" title="" data-original-title="Expand"></i>
                    </button>
                    <!-- End Navbar Vertical Toggle -->

                    <div class="navbar-nav-wrap-content-left d-none d-xl-block">
                        <!-- Navbar Vertical Toggle -->
                        <button type="button" class="js-navbar-vertical-aside-toggle-invoker close">
                            <i class="tio-first-page navbar-vertical-aside-toggle-short-align" data-toggle="tooltip" data-placement="right" title="" data-original-title="Collapse"></i>
                            <i class="tio-last-page navbar-vertical-aside-toggle-full-align"></i>
                        </button>
                        <!-- End Navbar Vertical Toggle -->
                    </div>
                </div>

                <!-- Content -->
                <div class="navbar-vertical-content">
                    <div class="sidebar--search-form py-3">
                        <div class="search--form-group">
                            <button type="button" class="btn"><i class="tio-search"></i></button>
                            <input type="text" class="js-form-search form-control form--control" id="search-bar-input" placeholder="Search Menu...">
                        </div>
                    </div>

                    <!-- Instagram-style Messages Toggle -->
                    <div class="sidebar--messages-toggle py-2">
                        <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2" 
                                onclick="toggleInstagramMessages()" id="instagram-messages-toggle"
                                style="border-radius: 8px; font-weight: 500;">
                            <i class="tio-messages-outlined"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements">{{translate('Messages')}}</span>
                            @php($message=\App\Model\Conversation::where('checked',0)->distinct('user_id')->count())
                            @if($message > 0)
                                <span class="badge badge-danger rounded-pill" id="sidebar-message-count">{{$message}}</span>
                            @endif
                        </button>
                    </div>

                    <ul class="navbar-nav navbar-nav-lg nav-tabs">
                        
                        <!-- 1. DASHBOARD -->
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link" href="{{route('admin.dashboard')}}" title="{{translate('Dashboard')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('Dashboard')}}
                                </span>
                            </a>
                        </li>

                        <!-- 2. POINT OF SALE -->
                        @if(Helpers::module_permission_check(MANAGEMENT_SECTION['pos_management']))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/pos*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-shopping-cart nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Point of Sale')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/pos*')?'block':'none'}}">
                                <li class="nav-item {{Request::is('admin/pos')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.pos.index')}}" title="{{translate('New Sale')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('New Sale')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/pos/orders')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.pos.orders')}}" title="{{translate('POS Orders')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{translate('POS Orders')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">0</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        <!-- 3. ORDER MANAGEMENT -->
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/orders/*') || Request::is('admin/verify-offline-payment*') || Request::is('admin/table/order/*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-shopping-bag nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Order Management')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/order*') || Request::is('admin/verify-offline-payment*') || Request::is('admin/table/order*')?'block':'none'}}">
                                
                                <!-- Online Orders -->
                                @if(Helpers::module_permission_check(MANAGEMENT_SECTION['order_management']))
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/orders/*') || Request::is('admin/verify-offline-payment*')?'active':''}}">
                                    <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                        <i class="tio-globe nav-icon"></i>
                                        <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Online Orders')}}</span>
                                    </a>
                                    <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/orders/*') || Request::is('admin/verify-offline-payment*')?'block':'none'}}">
                                        <li class="nav-item {{Request::is('admin/verify-offline-payment*') ?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.verify-offline-payment', ['pending'])}}" title="{{translate('Verify_Offline_Payment')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Verify_Offline_Payment')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/orders/list/all')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.orders.list',['all'])}}" title="{{translate('All Orders')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate sidebar--badge-container">
                                                    <span>{{translate('All Orders')}}</span>
                                                    <span class="badge badge-soft-info badge-pill ml-1">0</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/orders/list/pending')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.orders.list',['pending'])}}" title="{{translate('Pending')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate sidebar--badge-container">
                                                    <span>{{translate('Pending')}}</span>
                                                    <span class="badge badge-soft-warning badge-pill ml-1">0</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/orders/list/confirmed')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.orders.list',['confirmed'])}}" title="{{translate('Confirmed')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate sidebar--badge-container">
                                                    {{translate('Confirmed')}}
                                                    <span class="badge badge-soft-success badge-pill ml-1">0</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/orders/list/delivered')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.orders.list',['delivered'])}}" title="{{translate('Delivered')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate sidebar--badge-container">
                                                    {{translate('Delivered')}}
                                                    <span class="badge badge-soft-success badge-pill ml-1">0</span>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- Table Orders -->
                                @if(Helpers::module_permission_check(MANAGEMENT_SECTION['order_management']))
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/table/order/*')?'active':''}}">
                                    <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                        <i class="tio-table nav-icon"></i>
                                        <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Table Orders')}}</span>
                                    </a>
                                    <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/table/order/*')?'block':'none'}}">
                                        <li class="nav-item {{Request::is('admin/table/order/list/all')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.table.order.list',['all'])}}" title="{{translate('All Table Orders')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate sidebar--badge-container">
                                                    {{translate('All Table Orders')}}
                                                    <span class="badge badge-soft-info badge-pill ml-1">0</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/table/order/list/cooking')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.table.order.list',['cooking'])}}" title="{{translate('Cooking')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate sidebar--badge-container">
                                                    {{translate('Cooking')}}
                                                    <span class="badge badge-soft-warning badge-pill ml-1">0</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/table/order/list/done')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.table.order.list',['done'])}}" title="{{translate('Ready to Serve')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate sidebar--badge-container">
                                                    {{translate('Ready to Serve')}}
                                                    <span class="badge badge-soft-success badge-pill ml-1">0</span>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                @endif
                                @endif
                            </ul>
                        </li>

                        <!-- 4. PRODUCT MANAGEMENT -->
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/category*') || Request::is('admin/product*') || Request::is('admin/addon*') || Request::is('admin/attribute*') || Request::is('admin/reviews/list') || Request::is('admin/cuisine*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-category nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Product Management')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/category*') || Request::is('admin/product*') || Request::is('admin/addon*') || Request::is('admin/attribute*') || Request::is('admin/reviews*') || Request::is('admin/cuisine*')?'block':'none'}}">
                                
                                <!-- Categories -->
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/category*')?'active':''}}">
                                    <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                        <i class="tio-folder nav-icon"></i>
                                        <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Categories')}}</span>
                                    </a>
                                    <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/category*')?'block':'none'}}">
                                        <li class="nav-item {{Request::is('admin/category/add')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.category.add')}}" title="{{translate('Main Categories')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Main Categories')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/category/add-sub-category')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.category.add-sub-category')}}" title="{{translate('Sub Categories')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Sub Categories')}}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- Products -->
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/product*') || Request::is('admin/addon*')?'active':''}}">
                                    <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                        <i class="tio-premium-outlined nav-icon"></i>
                                        <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Products')}}</span>
                                    </a>
                                    <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/product*') || Request::is('admin/addon*')?'block':'none'}}">
                                        <li class="nav-item {{Request::is('admin/product/add-new') ?'active':'' }}">
                                            <a class="nav-link" href="{{route('admin.product.add-new')}}" title="{{translate('Add Product')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Add Product')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/product/list') || Request::is('admin/product/edit*') ?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.product.list')}}" title="{{translate('Product List')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Product List')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/addon*')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.addon.add-new')}}" title="{{translate('Product Addons')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Product Addons')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/product/bulk-import')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.product.bulk-import')}}" title="{{translate('Bulk Import')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Bulk Import')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/product/bulk-export')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.product.bulk-export')}}" title="{{translate('Bulk Export')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Bulk Export')}}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- Reviews & Cuisine -->
                                <li class="nav-item {{Request::is('admin/reviews*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.reviews.list')}}">
                                        <i class="tio-star nav-icon"></i>
                                        <span class="text-truncate">{{translate('Product Reviews')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/cuisine*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.cuisine.add')}}">
                                        <i class="tio-restaurant nav-icon"></i>
                                        <span class="text-truncate">{{translate('Cuisine Types')}}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- 5. PROMOTION MANAGEMENT -->
                        @if(Helpers::module_permission_check(MANAGEMENT_SECTION['promotion_management']))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/banner*') || Request::is('admin/coupon*') || Request::is('admin/notification*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-megaphone nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Promotion')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/banner*') || Request::is('admin/coupon*') || Request::is('admin/notification*')?'block':'none'}}">
                                <li class="nav-item {{Request::is('admin/banner*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.banner.list')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Banners')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/coupon*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.coupon.add-new')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Coupons')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/notification*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.notification.add-new')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Instant Notifications')}}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        <!-- 6. COMMUNICATIONS -->
                        @if(Helpers::module_permission_check(MANAGEMENT_SECTION['help_and_support_management']))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/message*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-messages nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Communications')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/message*')?'block':'none'}}">
                                <li class="nav-item {{Request::is('admin/message*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.message.list')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Messages')}}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        <!-- 7. REPORTS & ANALYTICS -->
                        @if(Helpers::module_permission_check(MANAGEMENT_SECTION['report_and_analytics_management']))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/report*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-chart-bar-2 nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Reports')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/report*')?'block':'none'}}">
                                <li class="nav-item {{Request::is('admin/report/earning')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.report.earning')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Sales Report')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/report/order')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.report.order')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Order Report')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/report/product-report')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.report.product-report')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Item Report')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/report/sale-report')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.report.sale-report')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Credit Balance Report')}}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        <!-- 8. USER MANAGEMENT -->
                        @if(Helpers::module_permission_check(MANAGEMENT_SECTION['user_management']))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/customer*') || Request::is('admin/delivery-man*') || Request::is('admin/employee*') || Request::is('admin/custom-role*') || Request::is('admin/kitchen*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-poi-user nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('User Management')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/customer*') || Request::is('admin/delivery-man*') || Request::is('admin/employee*') || Request::is('admin/custom-role*') || Request::is('admin/kitchen*')?'block':'none'}}">
                                
                                <!-- Customers -->
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/customer*')?'active':''}}">
                                    <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                        <i class="tio-user nav-icon"></i>
                                        <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Customers')}}</span>
                                    </a>
                                    <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/customer*')?'block':'none'}}">
                                        <li class="nav-item {{Request::is('admin/customer/list') || Request::is('admin/customer/view*') ? 'active' : ''}}">
                                            <a class="nav-link" href="{{route('admin.customer.list')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Customer List')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/customer/wallet*') ?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.customer.wallet.add-fund')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Customer Wallet')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/customer/loyalty-point*') ?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.customer.loyalty-point.report')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Loyalty Points')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/customer/subscribed-email*')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.customer.subscribed_emails')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Subscribers')}}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- Staff & Delivery -->
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/delivery-man*') || Request::is('admin/employee*') || Request::is('admin/custom-role*') || Request::is('admin/kitchen*')?'active':''}}">
                                    <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                        <i class="tio-group nav-icon"></i>
                                        <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Staff & Delivery')}}</span>
                                    </a>
                                    <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/delivery-man*') || Request::is('admin/employee*') || Request::is('admin/custom-role*') || Request::is('admin/kitchen*')?'block':'none'}}">
                                        <li class="nav-item {{Request::is('admin/delivery-man*')? 'active' : ''}}">
                                            <a class="nav-link" href="{{route('admin.delivery-man.list')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Delivery Boys')}}</span>
                                            </a>
                                        </li>
                                        @if(auth('admin')->user()->admin_role_id == 1)
                                        <li class="nav-item {{Request::is('admin/employee*')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.employee.list')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Employees')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/custom-role*')? 'active': ''}}">
                                            <a class="nav-link" href="{{route('admin.custom-role.create')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Roles & Permissions')}}</span>
                                            </a>
                                        </li>
                                        @endif
                                        <li class="nav-item {{Request::is('admin/kitchen*')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.kitchen.list')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Chefs')}}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        @endif

                        <!-- 9. TABLE MANAGEMENT -->
                        @if(Helpers::module_permission_check(MANAGEMENT_SECTION['table_management']))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/table*') || Request::is('admin/promotion*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-table nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('Table Management')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/table*') || Request::is('admin/promotion*')?'block':'none'}}">
                                <li class="nav-item {{Request::is('admin/table/list') || Request::is('admin/table/update*') ?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.table.list')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Tables')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/table/index')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.table.index')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Table Availability')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/promotion*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.promotion.create')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{translate('Table Promotions')}}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        <!-- 10. SYSTEM SETTINGS -->
                        @if(Helpers::module_permission_check(MANAGEMENT_SECTION['system_management']))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/business-settings*') || Request::is('admin/branch*') || Request::is('admin/system-addon*') || Request::is('admin/payment/configuration/*') || Request::is('admin/sms/configuration/*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-settings nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('System Settings')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/business-settings*') || Request::is('admin/branch*') || Request::is('admin/system-addon*') || Request::is('admin/payment/configuration/*') || Request::is('admin/sms/configuration/*')?'block':'none'}}">
                                
                                <!-- General Settings -->
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/business-settings/restaurant*') || Request::is('admin/business-settings/email-setup*') || Request::is('admin/business-settings/web-app/system-setup*')?'active':''}}">
                                    <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                        <i class="tio-building nav-icon"></i>
                                        <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('General Settings')}}</span>
                                    </a>
                                    <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/business-settings/restaurant*') || Request::is('admin/business-settings/email-setup*') || Request::is('admin/business-settings/web-app/system-setup*')?'block':'none'}}">
                                        <li class="nav-item {{Request::is('admin/business-settings/restaurant*')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.business-settings.restaurant.restaurant-setup')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Company')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/business-settings/email-setup*') ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route('admin.business-settings.email-setup',['user','new-order']) }}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Mail')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/business-settings/web-app/system-setup*')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.business-settings.web-app.system-setup.language.index')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Languages')}}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- System Settings -->
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/business-settings/web-app/third-party*')?'active':''}}">
                                    <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                        <i class="tio-running nav-icon"></i>
                                        <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('System Settings')}}</span>
                                    </a>
                                    <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/business-settings/web-app/third-party*')?'block':'none'}}">
                                        <li class="nav-item {{Request::is('admin/business-settings/web-app/third-party/payment-method*') || Request::is('admin/business-settings/web-app/third-party/offline-payment*')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.business-settings.web-app.payment-method')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Payment Gateway')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/business-settings/web-app/third-party/fcm*')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.business-settings.web-app.third-party.fcm-index')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Notifications')}}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{Request::is('admin/business-settings/web-app/social-media')?'active':''}}">
                                            <a class="nav-link" href="{{route('admin.business-settings.web-app.third-party.social-media')}}">
                                                <span class="tio-circle nav-indicator-icon"></span>
                                                <span class="text-truncate">{{translate('Social Media')}}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <!-- Branches -->
                                <li class="nav-item {{Request::is('admin/branch*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.branch.list')}}">
                                        <i class="tio-shop nav-icon"></i>
                                        <span class="text-truncate">{{translate('Branches')}}</span>
                                    </a>
                                </li>

                                <!-- System Addons -->
                                <li class="nav-item {{Request::is('admin/system-addon')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.system-addon.index')}}">
                                        <i class="tio-add-circle-outlined nav-icon"></i>
                                        <span class="text-truncate">{{translate('System Addons')}}</span>
                                    </a>
                                </li>
                                @if(count(config('addon_admin_routes'))>0)
                                <li class="nav-item {{Request::is('admin/payment/configuration/*') || Request::is('admin/sms/configuration/*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.payment.configuration.index')}}">
                                        <i class="tio-puzzle nav-icon"></i>
                                        <span class="text-truncate">{{translate('Addon Menus')}}</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif

                        <li class="nav-item pt-10">
                            <div class=""></div>
                        </li>
                    </ul>
                </div>
                <!-- End Content -->
            </div>
        </div>
    </aside>
</div>

<div id="sidebarCompact" class="d-none">
</div>

@push('script_2')
    <script>
        $(window).on('load' , function() {
            if($(".navbar-vertical-content li.active").length) {
                $('.navbar-vertical-content').animate({
                    scrollTop: $(".navbar-vertical-content li.active").offset().top - 150
                }, 10);
            }
        });

        //Sidebar Menu Search
        var $rows = $('.navbar-vertical-content  .navbar-nav > li');
        $('#search-bar-input').keyup(function() {
            var val = $.trim($(this).val()).replace(/ +/g, ' ').toLowerCase();

            $rows.show().filter(function() {
                var text = $(this).text().replace(/\s+/g, ' ').toLowerCase();
                return !~text.indexOf(val);
            }).hide();
        });
    </script>
@endpush
