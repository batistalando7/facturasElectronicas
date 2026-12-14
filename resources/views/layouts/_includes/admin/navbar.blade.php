    <header class="nxl-header">
        <div class="header-wrapper">
            <!--! [Start] Header Left !-->
            <div class="header-left d-flex align-items-center gap-4">
                <!--! [Start] nxl-head-mobile-toggler !-->
                <a href="javascript:void(0);" class="nxl-head-mobile-toggler" id="mobile-collapse">
                    <div class="hamburger hamburger--arrowturn">
                        <div class="hamburger-box">
                            <div class="hamburger-inner"></div>
                        </div>
                    </div>
                </a>
                <!--! [Start] nxl-head-mobile-toggler !-->
                <!--! [Start] nxl-navigation-toggle !-->
                <div class="nxl-navigation-toggle">
                    <a href="javascript:void(0);" id="menu-mini-button">
                        <i class="feather-align-left"></i>
                    </a>
                    <a href="javascript:void(0);" id="menu-expend-button" style="display: none">
                        <i class="feather-arrow-right"></i>
                    </a>
                </div>
                <!--! [End] nxl-navigation-toggle !-->
            </div>
            <!--! [End] Header Left !-->
            <!--! [Start] Header Right !-->
            <div class="header-right ms-auto">
                <div class="d-flex align-items-center">
                    {{-- <div class="dropdown nxl-h-item nxl-header-search">
                        <form action="{{ route('admin.navbarSearch') }}" method="get">
                            <div class="input-group search-form">
                                <input type="text" name="q" class="form-control search-input-field"
                                    placeholder="Pesquisar..." />
                            </div>
                        </form>
                    </div> --}}
                    <div class="nxl-h-item d-none d-sm-flex">
                        <div class="full-screen-switcher">
                            <a href="javascript:void(0);" class="nxl-head-link me-0"
                                onclick="$('body').fullScreenHelper('toggle');">
                                <i class="feather-maximize maximize"></i>
                                <i class="feather-minimize minimize"></i>
                            </a>
                        </div>
                    </div>
                    <div class="nxl-h-item dark-light-theme">
                        <a href="javascript:void(0);" class="nxl-head-link me-0 dark-button">
                            <i class="feather-moon"></i>
                        </a>
                        <a href="javascript:void(0);" class="nxl-head-link me-0 light-button" style="display: none">
                            <i class="feather-sun"></i>
                        </a>
                    </div>
                    <div class="dropdown nxl-h-item">
                        <a class="nxl-head-link me-3" data-bs-toggle="dropdown" href="#" role="button"
                            data-bs-auto-close="outside">
                            <i class="feather-bell"></i>
                            <span class="badge bg-danger nxl-h-badge">{{ $notifications->count() ?? '' }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-notifications-menu">
                            <div class="d-flex justify-content-between align-items-center notifications-head">
                                <h6 class="fw-bold text-dark mb-0">Notificações</h6>
                                <form action="{{ route('admin.notification.readAll') }}" method="post">
                                    @csrf

                                    <button class="fs-11 text-success bg-light text-end ms-auto" style="border: none;"
                                        title="Make as Read">
                                        <i class="feather-check"></i>
                                        <span>Marcar todas como lidas</span>
                                    </button>
                                </form>
                            </div>
                            @forelse ($notifications as $data)
                                <div class="notifications-item">
                                    {{-- <img src="{{ asset('img/news/'. $data->data['image  '])}}" alt="" class="rounded me-3 border"> --}}
                                    <div class="notifications-desc">
                                        @if (isset($data->data['VacationRequest_id']))
                                            <a href="{{ route('admin.vacationRequests.show', $data->data['VacationRequest_id']) }}"
                                                class="font-body text-truncate-2-line">
                                                {{ $data->data['message'] }}
                                            </a>
                                        @else
                                            <span class="font-body text-truncate-2-line">
                                                {{ $data->data['message'] }}
                                            </span>
                                        @endif
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div
                                                class="notifications-date text-muted border-bottom border-bottom-dashed">
                                                {{ $data->created_at->diffForHumans() }}</div>
                                            <div class="d-flex align-items-center float-end gap-2">
                                                <a href="javascript:void(0);"
                                                    class="d-block wd-8 ht-8 rounded-circle bg-gray-300"
                                                    data-bs-toggle="tooltip" title="Make as Read"></a>
                                                <a href="javascript:void(0);" class="text-danger"
                                                    data-bs-toggle="tooltip" title="Remove">
                                                    <i class="feather-x fs-12"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="notifications-item">
                                    <div class="notifications-desc">
                                        <span class="text-muted">Sem notificações</span>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="dropdown nxl-h-item">
                        <a href="javascript:void(0);" data-bs-toggle="dropdown" role="button"
                            data-bs-auto-close="outside">
                            @if (isset(Auth::user()->employee) && Auth::user()->employee->photo)
                                <img src="{{ asset('storage/' . Auth::user()->employee->photo) }}" alt="user-image"
                                    class="img-fluid user-avtar me-0" />
                            @else
                                <img src="{{ asset('assets/images/infosiFavicon.png') }}" alt="user-image"
                                    class="img-fluid user-avtar me-0" />
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-user-dropdown">
                            <div class="dropdown-header">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="text-dark mb-0">{{ Auth::user()->name ?? 'Menu' }} <span
                                                class="badge bg-soft-success text-success ms-1">{{ Auth::user()->role === 'admin' ? 'Administrador' : (Auth::user()->role === 'departmentHead' ? 'Chefe de Departamento' : 'Funcionário') }}</span>
                                        </h6>
                                        <span
                                            class="fs-12 fw-medium text-muted">{{ Auth::user()->email ?? 'admin@admin.com' }}</span>
                                    </div>
                                </div>
                            </div>
                            {{-- <!-- @if (Auth::user()->employee) --> --}}
                            <a href="{{ route('profile.index') }}" class="dropdown-item">
                                <i class="feather-user"></i>
                                <span>Meu Perfil</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('activity') }}" class="dropdown-item">
                                <i class="feather-trending-up"></i>
                                <span>Actividades</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('admin.user.edit', Auth::user()->slug) }}" class="dropdown-item">
                                <i class="feather-settings"></i>
                                <span>Definições</span>
                            </a>
                            {{-- <!-- @endif --> --}}
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                    class="feather-log-out"></i>
                                <span>Terminar Sessão</span></a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                style="display: none;">
                                @csrf

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--! [End] Header Right !-->
        </div>
    </header>
