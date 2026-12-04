<aside class="main-sidebar sidebar-light-primary elevation-4">
    <a href="{{ url('/dashboard') }}" class="brand-link">
        <img class="logo-brand" src="{{ asset('viewly_assets/dist/img/AdminLTELogo.png') }}" alt="Bwagen Admin">
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a href="{{ url('/dashboard') }}" class="nav-link">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/visitor_dashboard') }}" class="nav-link">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <p>
                            Visitors Dashboard
                        </p>
                    </a>
                </li>

                @if (Auth::user()->roles[0]->hasAnyPermission('monitor-dashboard'))
                    <li class="nav-item">
                        <a href="{{ url('/telescope') }}" class="nav-link">
                            <i class="fas fa-tachometer-alt nav-icon"></i>
                            <p>
                                Monitor Dashboard
                            </p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('make-list') ||
                        Auth::user()->roles[0]->hasAnyPermission('make-create') ||
                        Auth::user()->roles[0]->hasAnyPermission('model-list') ||
                        Auth::user()->roles[0]->hasAnyPermission('model-create') ||
                        Auth::user()->roles[0]->hasAnyPermission('package-list') ||
                        Auth::user()->roles[0]->hasAnyPermission('package-create') ||
                        Auth::user()->roles[0]->hasAnyPermission('field-list') ||
                        Auth::user()->roles[0]->hasAnyPermission('field-create') ||
                        Auth::user()->roles[0]->hasAnyPermission('stock-list') ||
                        Auth::user()->roles[0]->hasAnyPermission('stock-create'))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-car nav-icon"></i>
                            <p>
                                Listings
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            @can('field-list')
                                <li class="nav-item">
                                    <a href="{{ url('field') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Field Slug Listing</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>

                        <ul class="nav nav-treeview">
                            @can('make-list')
                                <li class="nav-item">
                                    <a href="{{ url('make') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Make Listing</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>

                        <ul class="nav nav-treeview">
                            @can('model-list')
                                <li class="nav-item">
                                    <a href="{{ url('model') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Model Listing</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>

                        <ul class="nav nav-treeview">
                            @can('package-list')
                                <li class="nav-item">
                                    <a href="{{ url('package') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Package Listing</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>

                        <ul class="nav nav-treeview">
                            @can('stock-list')
                                <li class="nav-item">
                                    <a href="{{ url('stock') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Stock Listing</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('blog-list') ||
                        Auth::user()->roles[0]->hasAnyPermission('blog-create') ||
                        Auth::user()->roles[0]->hasAnyPermission('blog-category-list') ||
                        Auth::user()->roles[0]->hasAnyPermission('blog-category-create'))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-newspaper nav-icon"></i>
                            <p>
                                Blog
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('blog-list')
                                <li class="nav-item">
                                    <a href="{{ url('blog') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Posts</p>
                                    </a>
                                </li>
                            @endcan
                            @can('blog-category-list')
                                <li class="nav-item">
                                    <a href="{{ url('blog-category') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Categories</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('user-list') || Auth::user()->roles[0]->hasAnyPermission('user-create'))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-users nav-icon"></i>
                            <p>
                                User
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('user-list')
                                <li class="nav-item">
                                    <a href="{{ route('users.index') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Users List</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('role-list') || Auth::user()->roles[0]->hasAnyPermission('role-create'))
                    <li class="nav-item">
                        <a href="user-user-role.html" class="nav-link">
                            <i class="fas fa-user-shield nav-icon"></i>
                            <p>
                                User Role
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('role-list')
                                <li class="nav-item">
                                    <a href="{{ url('roles') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>User Role List</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('section-list') ||
                        Auth::user()->roles[0]->hasAnyPermission('section-create'))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-tags nav-icon"></i>
                            <p>
                                Deals Section
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            @can('section-list')
                                <li class="nav-item">
                                    <a href="{{ url('section') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Section Listing</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('contact-list'))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-envelope-open-text nav-icon"></i>
                            <p>
                                Contact Forms
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            @can('contact-list')
                                <li class="nav-item">
                                    <a href="{{ url('contact') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listing</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('lead-list'))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="fas fa-bullseye nav-icon"></i>
                            <p>
                                Leads
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            @can('lead-list')
                                <li class="nav-item">
                                    <a href="{{ url('lead') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listing</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endif

                @php
                    $sidebarRole = Auth::check() && Auth::user()->roles->isNotEmpty()
                        ? strtolower(Auth::user()->roles[0]->name ?? '')
                        : '';
                @endphp
                @if (in_array($sidebarRole, ['admin', 'super admin', 'super-admin']))
                    <li class="nav-item">
                        <a href="{{ url('/admin/import-rates') }}" class="nav-link">
                            <i class="fas fa-percent nav-icon"></i>
                            <p>Import Rates</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('audit-report'))
                    <li class="nav-item">
                        <a href="{{ url('audit-report') }}" class="nav-link">
                            <i class="fas fa-clipboard-list nav-icon"></i>
                            <p>
                                Audit Logs
                            </p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->roles[0]->hasAnyPermission('server-report'))
                    <li class="nav-item">
                        <a href="{{ url('log-viewer') }}" class="nav-link">
                            <i class="fas fa-server nav-icon"></i>
                            <p>
                                Server Logs
                            </p>
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a href="{{ url('view-profile') }}" class="nav-link">
                        <i class="fas fa-cog nav-icon"></i>
                        <p>
                            Settings
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
