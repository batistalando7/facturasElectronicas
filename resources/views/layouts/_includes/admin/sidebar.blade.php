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
            <ul class="nxl-navbar">{{--  --}}
                @can(['isAdmin', 'isDepartmentHead'])
                    <li class="nxl-item nxl-caption">
                        <label>Gestão de Pessoas</label>
                    </li>
                    <!-- Painel -->
                    <li class="nxl-item nxl-caption">
                        <label>Painel de Indicadores</label>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a class="nxl-link" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>
                            Painel de Controle</a>
                    </li>
                @endcan

                {{-- <li class="nxl-item nxl-hasmenu">
                    <a class="nxl-link" href="{{ route('admin.reports.index') }}"><i
                            class="fas fa-globe me-2"></i> Relatórios</a>
                </li> --}}

                @can('isAdmin')
                    <!-- Direção Geral -->
                    <!-- $condition: Verificando se o usuario autenticado tem o cargo de diretor -->
                    @if ($condition)
                        <li class="nxl-item nxl-caption">
                            <label>Direcção Geral</label>
                        </li>
                        <li class="nxl-item nxl-hasmenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.director.pendingVacations') }}"><i
                                    class="fas fa-check-double me-2"></i>Aprovação de Férias</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.director.pendingLeaves') }}"><i
                                    class="fas fa-check-double me-2"></i>Aprovação de Licensas</a></li>
                        </li>
                    @endif
                    <!-- Estrutura Organizacional -->

                    <!-- Gestão de Pessoal -->
                    <li class="nxl-item nxl-caption">
                        <label>Gestão de Pessoal</label>
                    </li>
                    <li class="nxl-item">
                        <a class="nxl-link" href="{{ route('admin.employees.index') }}">
                            <span class="nxl-micon"><i class="fas fa-users me-2"></i></span>
                            <span class="nxl-mtext">Funcionários</span>
                        </a>
                    </li>
                    <li class="nxl-item">
                        <a class="nxl-link" href="{{ route('admin.interns.index') }}">
                            <span class="nxl-micon"><i class="fas fa-user-graduate me-2"></i></span>
                            <span class="nxl-mtext">Estagiários</span>
                        </a>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.retirements.index') }}">
                            <span class="nxl-micon"><i class="fas fa-user-check me-2"></i></span>
                            <span class="nxl-mtext">Reforma</span>
                        </a>
                    </li>

                    <!-- Licenças e Movimentações -->
                    <li class="nxl-item nxl-caption">
                        <label>Licenças e Movimentações</label>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.leaveRequests.index') }}">
                            <span class="nxl-micon"><i class="fas fa-file-alt me-2"></i></span>
                            <span class="nxl-mtext">Pedidos de Licença </span>
                        </a>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.mobilities.index') }}">
                            <span class="nxl-micon"><i class="fas fa-exchange-alt me-2"></i></span>
                            <span class="nxl-mtext">Mobilidade</span>
                        </a>
                    </li>

                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.secondments.index') }}">
                            <span class="nxl-micon"><i class="fa-solid fa-users-rays me-2"></i></span>
                            <span class="nxl-mtext">Destacamento</span>
                        </a>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.serviceMissions.index') }}">
                            <span class="nxl-micon"><i class="fas fa-server me-2"></i></span>
                            <span class="nxl-mtext">Missão de Serviço</span>
                        </a>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.extras.index') }}">
                            <span class="nxl-micon"><i class="fas fa-briefcase me-2"></i></span>
                            <span class="nxl-mtext">Trabalhos Extras</span>
                        </a>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.vacationRequests.index') }}">
                            <span class="nxl-micon"><i class="fas fa-umbrella-beach me-2"></i></span>
                            <span class="nxl-mtext">Pedido de Férias</span>
                        </a>
                    </li>
                    <!-- Administração e Controle -->
                    <li class="nxl-item nxl-caption">
                        <label>Administração e Finanças</label>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.attendances.index') }}">
                            <span class="nxl-micon"><i class="fa-solid fa-calendar-check me-2"></i></span>
                            <span class="nxl-mtext">Mapa de Efectividade</span>
                        </a>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.salaryPayments.index') }}">
                            <span class="nxl-micon"><i class="fa-solid fa-money-check-dollar me-2"></i></span>
                            <span class="nxl-mtext">Salário</span>
                        </a>
                    </li>

                    {{-- Módulo de fornecedor (Material) --}}
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.suppliers.index') }}">
                            <span class="nxl-micon"><i class="fas fa-box me-2"></i></span>
                            <span class="nxl-mtext">Fornecedor</span>
                        </a>
                    </li>

                    {{-- Módulo de Infraestrutura (Material) --}}
                    <li class="nav-item nxl-hasmenu">
                        <a class="nxl-link" href="{{ route('admin.infrastructures.index') }}">
                            <span class="nxl-micon"><i class="fas fa-tools me-2"></i></span>
                            <span class="nxl-mtext">Infraestrutura</span>
                        </a>
                    </li>

                    {{-- Módulo de Património (Heritage) --}}
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.heritages.index') }}">
                            <span class="nxl-micon"><i class="fas fa-building me-2"></i></span>
                            <span class="nxl-mtext">Património</span>
                        </a>
                    </li>

                    <!-- Frota e Transporte -->
                    <li class="nxl-item nxl-caption">
                        <label>Frota e Transporte</label>
                    </li>

                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.vehicles.index') }}">
                            <span class="nxl-micon"><i class="fas fa-truck me-2"></i></span>
                            <span class="nxl-mtext">Veículos</span>
                        </a>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.resourceAssignments.index') }}">
                            <span class="nxl-micon"><i class="fas fa-user-tie me-2"></i></span>
                            <span class="nxl-mtext">Atribuir Veículos</span>
                        </a>
                    </li>
                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.maintenances.index') }}">
                            <span class="nxl-micon"><i class="fas fa-tools me-2"></i></span>
                            <span class="nxl-mtext">Manutenção</span>
                        </a>
                    </li>


                    <!-- Geral -->
                    <li class="nxl-item nxl-caption">
                        <label>Geral</label>
                    </li>

                    <li class="nav-item nxl-item">
                        <a class="nxl-link" href="{{ route('admin.statutes.index') }}">
                            <span class="nxl-micon"><i class="fas fa-file-alt me-2"></i></span>
                            <span class="nxl-mtext">Estatuto</span>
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
                @endcan
                @can('isDepartmentHead')
                    @include('extra._sidebar.departmentHead')
                    {{-- @if ($hasRhMenu)
                        <!-- Área Administrativa (RH) -->
                        <li class="nxl-item nxl-caption">
                            <label>Área Administrativa (RH)</label>
                        </li>
                        <li class="nxl-item nxl-hasmenu">
                            <a class="nxl-link" href="javascript:void(0);">
                                <span class="nxl-micon"><i class="fas fa-user-cog"></i></span>
                                <span class="nxl-mtext">Gestão RH</span>
                                <span class="nxl-arrow"><i class="fas fa-chevron-right"></i></span>
                            </a>
                            <ul class="nxl-submenu">
                                <li class="nxl-item"><a class="nxl-link"
                                        href="{{ route('admin.hr.pendingVacations') }}"><i
                                            class="fas fa-umbrella-beach me-2"></i>Férias para Encaminhar</a></li>
                            </ul>
                        </li>
                    @endif --}}
                @endcan
                @can('isEmployee')
                    @include('extra._sidebar.employee')
                @endcan
                {{-- <li class="nxl-item nxl-hasmenu">
                    <a class="nxl-link" href="{{ route('admin.newChat.index') }}"><i
                            class="fas fa-comments me-2"></i>Chat</a>
                </li> --}}
            </ul>
        </div>
    </div>
</nav>
