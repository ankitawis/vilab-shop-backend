<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ViLab Shop Admin Panel</title>

    @if(file_exists(public_path('assets/images/favicons/favicon-32x32.png')))
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}">
    @endif
    @if(file_exists(public_path('assets/images/favicons/favicon.ico')))
        <link rel="shortcut icon" href="{{ asset('assets/images/favicons/favicon.ico') }}">
    @endif
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />

    <link href="{{ asset('customDashboard/css/mainStyle.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <link href="{{ asset('assets/styles/fonts.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.css" />
    <script type="importmap">
        {
            "imports": {
                "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.js",
                "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.1/"
            }
        }
    </script>

    <style>
        .ck-editor__editable:not(.ck-editor__nested-editable) {
            min-height: 200px;
        }
        .ck-reset.ck-editor.ck-rounded-corners:nth-child(odd) {
            display: none;
        }
        .ck-editor__editable,
        .ck-editor__editable *,
        .ck.ck-content,
        .ck.ck-content * {
            font-family: 'PrimaryFont', 'Poppins', 'Plus Jakarta Sans', sans-serif !important;
        }
        .ck-editor__editable {
            font-size: 14.5px !important;
            line-height: 1.85 !important;
            color: #334155 !important;
        }
        .app-main .app-main__inner {
            padding: 15px 15px 0;
            flex: 1;
        }
        .tabsIconsStyle {
            font-size: 14px !important;
            padding: 0 8px;
            color: rgb(73, 73, 73) !important;
        }
        .modal-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding: 1rem 1rem;
            border-bottom: none !important;
        }
        .modal-footer {
            border-top: none !important;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="app-container app-theme-white body-tabs-shadow fixed-header fixed-sidebar">
        <div class="app-header header-shadow">
            <div class="app-header__logo">
                <div class="logo-src font-weight-bold text-dark d-flex align-items-center" style="font-size: 1.05rem;">
                    @if(file_exists(public_path('assets/images/naivologo.png')))
                        <img src="{{ asset('assets/images/naivologo.png') }}" alt="ViLab" style="height: 28px; width: auto; margin-right: 8px;">
                    @endif
                    <span>Shop Admin</span>
                </div>
                <div class="header__pane ml-auto">
                    <div>
                        <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                            <span class="hamburger-box"><span class="hamburger-inner"></span></span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="app-header__mobile-menu">
                <div>
                    <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                        <span class="hamburger-box"><span class="hamburger-inner"></span></span>
                    </button>
                </div>
            </div>
            <div class="app-header__menu">
                <span>
                    <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                        <span class="btn-icon-wrapper"><i class="fa fa-ellipsis-v fa-w-6"></i></span>
                    </button>
                </span>
            </div>
            <div class="app-header__content">
                <div class="app-header-left">
                    <span class="badge badge-danger px-3 py-2" style="border-radius: 999px; font-weight: 600; font-size: 0.78rem;">
                        <i class="fa-solid fa-store mr-1"></i> ViLab Standalone Shop Admin
                    </span>
                    <a href="{{ config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173')) }}" target="_blank" rel="noopener"
                       class="btn btn-sm btn-outline-secondary ml-3" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Open Storefront
                    </a>
                </div>
                <div class="app-header-right">
                    @php
                        $adminUser  = Auth::guard('admin')->user();
                        $adminName  = $adminUser->admin_name ?? 'Admin';
                        $adminEmail = $adminUser->admin_email ?? 'admin@vilab.com';
                    @endphp
                    <div class="header-btn-lg pr-0">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="btn-group" id="adminUserDropdownContainer">
                                        <a href="javascript:void(0);" id="adminUserDropdownBtn" class="p-0 btn d-flex align-items-center" style="cursor: pointer;">
                                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                                                  style="width: 40px; height: 40px; background: #fee2e2; color: #dc2626; border: 1.5px solid #fecaca;">
                                                <i class="fa fa-user" style="font-size: 16px;"></i>
                                            </span>
                                            <span class="ml-2 d-none d-sm-inline font-weight-bold text-dark" style="font-size: 0.88rem;">{{ $adminName }}</span>
                                            <i class="fa fa-angle-down ml-2 opacity-8"></i>
                                        </a>

                                        <div id="adminUserDropdownMenu" tabindex="-1" role="menu" aria-hidden="true"
                                             class="rm-pointers dropdown-menu-lg dropdown-menu dropdown-menu-right border"
                                             style="border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.12); border: none; padding: 0; min-width: 280px; overflow: hidden; display: none;">
                                            <div class="dropdown-menu-header m-0">
                                                <div class="dropdown-menu-header-inner bg-light text-dark p-4 text-center">
                                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-2"
                                                          style="width: 72px; height: 72px; background: #fee2e2; color: #dc2626; border: 3px solid #fff;">
                                                        <i class="fa fa-user" style="font-size: 32px;"></i>
                                                    </span>
                                                    <h5 class="mb-1 font-weight-bold text-dark">{{ $adminName }}</h5>
                                                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                                                        <i class="fa fa-envelope mr-1"></i> {{ $adminEmail }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="p-3 bg-white">
                                                <form method="POST" action="{{ route('admin.panelLogout') }}" id="admin-logout-form" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-block text-left d-flex align-items-center"
                                                            style="border-radius: 8px; padding: 10px 15px; color: #dc2626; background-color: #fef2f2; font-weight: 600; border: none;">
                                                        <i class="fa fa-sign-out-alt mr-3"></i> <span>Logout</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-main">
            <div class="app-sidebar sidebar-shadow">
                <div class="app-header__logo">
                    <div class="logo-src">Shop Admin</div>
                </div>
                <div class="scrollbar-sidebar">
                    @include('panels.adminPanel.components.sidebar')
                </div>
            </div>
            <div class="app-main__outer">
                @yield('panel')
                @include('panels.adminPanel.components.footer')
            </div>
        </div>
    </div>

    <div class="app-drawer-overlay d-none animated fadeIn"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }

            var btn = document.getElementById('adminUserDropdownBtn');
            var menu = document.getElementById('adminUserDropdownMenu');
            var container = document.getElementById('adminUserDropdownContainer');
            if (btn && menu) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var open = menu.style.display === 'block';
                    menu.style.display = open ? 'none' : 'block';
                    menu.classList.toggle('show', !open);
                });
                document.addEventListener('click', function(e) {
                    if (container && !container.contains(e.target)) {
                        menu.style.display = 'none';
                        menu.classList.remove('show');
                    }
                });
            }
        });
    </script>

    <script type="text/javascript" src="{{ asset('customDashboard/script/mainScript.js') }}"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
        $(document).ready(function() {
            if ($('#myDataTable').length) {
                $('#myDataTable').DataTable({
                    paging: true,
                    searching: true,
                    ordering: true,
                    info: true,
                    lengthChange: true,
                    pageLength: 10,
                    responsive: true
                });
            }
            if ($('.myDataTable').length) {
                $('.myDataTable').DataTable({
                    paging: true,
                    searching: true,
                    ordering: true,
                    info: true,
                    lengthChange: true,
                    pageLength: 10,
                    responsive: true
                });
            }
        });
    </script>

    <x-admin-toast />
    @stack('scripts')
</body>

</html>
