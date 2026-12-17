<nav class="nxl-navigation">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('dashboard') }}" class="b-brand">
                <!-- ========   change your logo hear   ============ -->
                <img src="{{ asset('images/infosi/infosiLogo.png') }}" alt="INFOSI RH Logo" width="200"
                    class="logo logo-lg" />
                <img src="{{ asset('assets/images/infosiFavicon.png') }}" alt="" class="logo logo-sm" />
            </a>
        </div>
        <div class="navbar-content">
            <ul class="nxl-navbar">
                <!-- Painel -->
                <li class="nxl-item nxl-caption">
                    <label>Painel de Indicadores</label>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a class="nxl-link" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>
                        Painel de Controle</a>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a class="nxl-link" href="javascript:void(0);"><i
                            class="fas fa-globe me-2"></i> Relatórios</a>
                </li>


                <!-- Geral -->
                <li class="nxl-item nxl-caption">
                    <label>Geral</label>
                </li>
                <li class="nav-item nxl-item">
                    <a class="nxl-link" href="{{ route('admin.tenants.list') }}">
                        <span class="nxl-micon"><i class="fas fa-briefcase me-2"></i></span>
                        <span class="nxl-mtext">Empresas</span>
                    </a>
                </li>
                <li class="nav-item nxl-item">
                    <a class="nxl-link" href="{{ route('admin.user.index') }}">
                        <span class="nxl-micon"><i class="fas fa-users-cog me-2"></i></span>
                        <span class="nxl-mtext">Usuários</span>
                    </a>
                </li>
                <li class="nav-item nxl-item">
                    <a class="nxl-link" href="{{ route('admin.settings.index') }}">
                        <span class="nxl-micon"><i class="fas fa-gear me-2"></i></span>
                        <span class="nxl-mtext">Configurações</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
