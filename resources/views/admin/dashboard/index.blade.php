@extends('layouts.merge.admin')

@section('title', 'Dashboard Gestão de Capital Humano')

@section('content')
    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Painel de Controle</h5>
            </div>
            <ul class="breadcrumb">

                <li class="breadcrumb-item">Bem-vindo{{ ', ' . Auth::user()->name ?? '-' }}</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex d-md-none">
                    <a href="javascript:void(0)" class="page-header-right-close-toggle">
                        <i class="feather-arrow-left me-2"></i>
                        <span>Back</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- [ page-header ] end -->

    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">

            {{-- @if (Auth::user()->role === 'admin' || Auth::user()->role === 'director') --}}
            <!-- Total de Funcionários -->
            <div class="col-xxl-3 col-md-6">
                <div class="card stretch stretch-full hover-card">
                    <div class="card-body" onclick="window.location='{{ route('admin.employees.index') }}'">
                        <div class="d-flex align-items-start justify-content-between mb-4">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="avatar-text avatar-lg bg-gray-200">
                                    <i class="fas fa-users text-primary"></i>
                                </div>
                                <div>
                                    <div class="fs-4 fw-bold text-dark">{{ $totalEmployees }}</div>
                                    <h3 class="fs-13 fw-semibold ">Total de Funcionários</h3>
                                </div>
                            </div>
                            <a href="{{ route('admin.employees.index') }}" class="">
                                <i data-feather="more-vertical"></i>
                            </a>
                        </div>

                        <div class="pt-4">
                            <div class="d-flex align-items-center justify-content-between">
                                {{-- <a href="{{ route('admin.employees.index') }}"
                                    class="fs-12 fw-medium text-muted text-truncate-1-line">Ver Lista</a> --}}
                                <div class="w-100 text-end">
                                    <span class="fs-12 text-dark">{{ $totalEmployees }}</span>
                                    <span class="fs-11 text-muted">(100%)</span>
                                </div>
                            </div>
                            <div class="progress mt-2 ht-3">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Funcionários Ativos -->
            <div class="col-xxl-3 col-md-6">
                <div class="card stretch stretch-full hover-card">
                    <div class="card-body"
                        onclick="window.location='{{ route('admin.employees.index', ['status' => 1]) }}'">
                        <div class="d-flex align-items-start justify-content-between mb-4">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="avatar-text avatar-lg bg-gray-200">
                                    <i class="fas fa-users text-success"></i>
                                    <i class="fas fa-check text-success small-icon"></i>
                                </div>
                                <div>
                                    <div class="fs-4 fw-bold text-dark">{{ $activeEmployees }}</div>
                                    <h3 class="fs-13 fw-semibold "> Funcionários Activos</h3>
                                </div>
                            </div>
                            <a href="{{ route('admin.employees.index', ['status' => 1]) }}" class="">
                                <i data-feather="more-vertical"></i>
                            </a>
                        </div>
                        <div class="pt-4">
                            <div class="d-flex align-items-center justify-content-between">
                                {{-- <a href="{{ route('admin.employees.filterByStatus', ['status' => 'active']) }}"
                                    class="fs-12 fw-medium text-muted text-truncate-1-line">Ver Lista</a> --}}
                                <div class="w-100 text-end">
                                    <span class="fs-12 text-dark">{{ $activeEmployees }}</span>
                                    <span
                                        class="fs-11 text-muted">({{ $totalEmployees > 0 ? round(($activeEmployees / $totalEmployees) * 100) : 0 }}%)</span>
                                </div>
                            </div>
                            <div class="progress mt-2 ht-3">
                                <div class="progress-bar bg-success" role="progressbar"
                                    style="width: {{ $totalEmployees > 0 ? round(($activeEmployees / $totalEmployees) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Funcionários Destacados -->
            <div class="col-xxl-3 col-md-6">
                <div class="card stretch stretch-full hover-card">
                    <div class="card-body" onclick="window.location='{{ route('admin.secondments.index') }}'">
                        <div class="d-flex align-items-start justify-content-between mb-4">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="avatar-text avatar-lg bg-gray-200">
                                    <i class="fas fa-user text-warning"></i>
                                    <i class="fas fa-paper-plane small-icon text-warning"></i>
                                </div>
                                <div>
                                    <div class="fs-4 fw-bold text-dark">{{ $highlightedEmployees }}</div>
                                    <h3 class="fs-13 fw-semibold ">Funcionários Destacados</h3>
                                </div>
                            </div>
                            <a href="{{ route('admin.secondments.index') }}" class="">
                                <i data-feather="more-vertical"></i>
                            </a>
                        </div>
                        <div class="pt-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <a href="{{ route('admin.secondments.index') }}"
                                    class="fs-12 fw-medium text-muted text-truncate-1-line">Ver Lista</a>
                                <div class="w-100 text-end">
                                    <span class="fs-12 text-dark">{{ $highlightedEmployees }}</span>
                                    <span
                                        class="fs-11 text-muted">({{ $totalEmployees > 0 ? round(($highlightedEmployees / $totalEmployees) * 100) : 0 }}%)</span>
                                </div>
                            </div>
                            <div class="progress mt-2 ht-3">
                                <div class="progress-bar bg-warning" role="progressbar"
                                    style="width: {{ $totalEmployees > 0 ? round(($highlightedEmployees / $totalEmployees) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Funcionários Reformados -->
            <div class="col-xxl-3 col-md-6">
                <div class="card stretch stretch-full hover-card">
                    <div class="card-body" onclick="window.location='{{ route('admin.retirements.index') }}'">
                        <div class="d-flex align-items-start justify-content-between mb-4">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="avatar-text avatar-lg bg-gray-200">
                                    <i class="fas fa-user-times text-danger"></i>
                                </div>
                                <div>
                                    <div class="fs-4 fw-bold text-dark">{{ $retiredEmployees }}</div>
                                    <h3 class="fs-13 fw-semibold ">Funcionários Reformados</h3>
                                </div>
                            </div>
                            <a href="{{ route('admin.retirements.index') }}" class="">
                                <i data-feather="more-vertical"></i>
                            </a>
                        </div>
                        <div class="pt-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <a href="{{ route('admin.retirements.index') }}"
                                    class="fs-12 fw-medium text-muted text-truncate-1-line">Ver Lista</a>
                                <div class="w-100 text-end">
                                    <span class="fs-12 text-dark">{{ $retiredEmployees }}</span>
                                    <span
                                        class="fs-11 text-muted">({{ $totalEmployees > 0 ? round(($retiredEmployees / $totalEmployees) * 100) : 0 }}%)</span>
                                </div>
                            </div>
                            <div class="progress mt-2 ht-3">
                                <div class="progress-bar bg-danger" role="progressbar"
                                    style="width: {{ $totalEmployees > 0 ? round(($retiredEmployees / $totalEmployees) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total de Mobilidades -->
            <div class="col-xxl-3 col-md-6">
                <div class="card stretch stretch-full hover-card">
                    <div class="card-body" onclick="window.location='{{ route('admin.mobilities.index') }}'">
                        <div class="d-flex align-items-start justify-content-between mb-4">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="avatar-text avatar-lg bg-gray-200">
                                    <i class="fas fa-user text-primary"></i>
                                    <i class="fas fa-exchange-alt small-icon text-primary"></i>
                                </div>
                                <div>
                                    <div class="fs-4 fw-bold text-dark">{{ $transferedEmployees }}</div>
                                    <h3 class="fs-13 fw-semibold ">Funcionários Movidos</h3>
                                </div>
                            </div>
                            <a href="{{ route('admin.mobilities.index') }}" class="">
                                <i data-feather="more-vertical"></i>
                            </a>
                        </div>
                        <div class="pt-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <a href="{{ route('admin.mobilities.index') }}"
                                    class="fs-12 fw-medium text-muted text-truncate-1-line">Ver Lista</a>
                                <div class="w-100 text-end">
                                    <span class="fs-12 text-dark">{{ $transferedEmployees }}</span>
                                    <span
                                        class="fs-11 text-muted">({{ $totalEmployees > 0 ? round(($transferedEmployees / $totalEmployees) * 100) : 0 }}
                                        %)</span>
                                </div>
                            </div>
                            <div class="progress mt-2 ht-3">
                                <div class="progress-bar bg-primary" role="progressbar"
                                    style="width: {{ $totalEmployees > 0 ? round(($transferedEmployees / $totalEmployees) * 100) : 0 }} %">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Funcionários Em Férias -->
            <div class="col-xxl-3 col-md-6">
                <div class="card stretch stretch-full hover-card">
                    <div class="card-body" onclick="window.location='{{ route('admin.vacationRequests.index') }}'">
                        <div class="d-flex align-items-start justify-content-between mb-4">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="avatar-text avatar-lg bg-gray-200">
                                    <i class="fas fa-user text-muetd"></i>
                                    <i class="fas fa-umbrella-beach small-icon text-muted"></i>
                                </div>
                                <div>
                                    <div class="fs-4 fw-bold text-dark">{{ $vacationRequests }}</div>
                                    <h3 class="fs-13 fw-semibold "> Funcionários Em Férias</h3>
                                </div>
                            </div>
                            <a href="{{ route('admin.employees.filterByStatus', ['status' => 'active']) }}"
                                class="">
                                <i data-feather="more-vertical"></i>
                            </a>
                        </div>
                        <div class="pt-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <a href="{{ route('admin.vacationRequests.index', ['approvalStatus' => 'Validado']) }}"
                                    class="fs-12 fw-medium text-muted text-truncate-1-line">Ver Lista</a>
                                <div class="w-100 text-end">
                                    <span class="fs-12 text-dark">{{ $vacationRequests }}</span>
                                    <span
                                        class="fs-11 text-muted">({{ $totalEmployees > 0 ? round(($vacationRequests / $totalEmployees) * 100) : 0 }}%)</span>
                                </div>
                            </div>
                            <div class="progress mt-2 ht-3">
                                <div class="progress-bar bg-muted" role="progressbar"
                                    style="width: {{ $totalEmployees > 0 ? round(($vacationRequests / $totalEmployees) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Funcionários Em licença -->
            <div class="col-xxl-3 col-md-6">
                <div class="card stretch stretch-full hover-card">
                    <div class="card-body"
                        onclick="window.location='{{ route('admin.leaveRequests.index', ['approvalStatus' => 'Validado']) }}'">
                        <div class="d-flex align-items-start justify-content-between mb-4">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="avatar-text avatar-lg bg-gray-200">
                                    <i class="fas fa-user text-muetd"></i>
                                    <i class="fas fa-calendar-check small-icon text-muted"></i>
                                </div>
                                <div>
                                    <div class="fs-4 fw-bold text-dark">{{ $leavedEmployees }}</div>
                                    <h3 class="fs-13 fw-semibold ">Funcionários Em Licença</h3>
                                </div>
                            </div>
                            <a href="{{ route('admin.leaveRequests.index') }}" class="">
                                <i data-feather="more-vertical"></i>
                            </a>
                        </div>
                        <div class="pt-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <a href="{{ route('admin.leaveRequests.index', ['approvalStatus' => 'Validado']) }}"
                                    class="fs-12 fw-medium text-muted text-truncate-1-line">Ver Lista</a>
                                <div class="w-100 text-end">
                                    <span class="fs-12 text-dark">{{ $leavedEmployees }}</span>
                                    <span
                                        class="fs-11 text-muted">({{ $totalEmployees > 0 ? round(($leavedEmployees / $totalEmployees) * 100) : 0 }}%)</span>
                                </div>
                            </div>
                            <div class="progress mt-2 ht-3">
                                <div class="progress-bar bg-muted" role="progressbar"
                                    style="width: {{ $totalEmployees > 0 ? round(($leavedEmployees / $totalEmployees) * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estagiários -->
            <div class="col-xxl-3 col-md-6">
                <div class="card stretch stretch-full hover-card">
                    <div class="card-body" onclick="window.location='{{ route('admin.interns.index') }}'">
                        <div class="d-flex align-items-start justify-content-between mb-4">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="avatar-text avatar-lg bg-gray-200">
                                    <i class="fas fa-user-graduate text-info"></i>
                                </div>
                                <div>
                                    <div class="fs-4 fw-bold text-dark">{{ $totalInterns }}</div>
                                    <h3 class="fs-13 fw-semibold text-truncate-1-line">Estagiários</h3>
                                </div>
                            </div>
                            <a href="{{ route('admin.interns.index') }}" class="">
                                <i data-feather="more-vertical"></i>
                            </a>
                        </div>
                        <div class="pt-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <a href="{{ route('admin.interns.index') }}"
                                    class="fs-12 fw-medium text-muted text-truncate-1-line">Ver Lista</a>
                                <div class="w-100 text-end">
                                    <span class="fs-12 text-dark">{{ $totalInterns }}</span>
                                    <span class="fs-11 text-muted">({{ $totalInterns > 0 ? 100 : 0 }}%)</span>
                                </div>
                            </div>
                            <div class="progress mt-2 ht-3">
                                <div class="progress-bar bg-info" role="progressbar"
                                    style="width: {{ $totalInterns > 0 ? 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Gráficos de Círculo -->
            <div class="col-xxl-6">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <h5 class="card-title">Funcionários por Vínculo</h5>
                        <div class="card-header-action">
                            <div class="card-header-btn">
                                <div data-bs-toggle="tooltip" title="Delete">
                                    <a href="javascript:void(0);" class="avatar-text avatar-xs bg-danger"
                                        data-bs-toggle="remove"> </a>
                                </div>
                                <div data-bs-toggle="tooltip" title="Refresh">
                                    <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning"
                                        data-bs-toggle="refresh"> </a>
                                </div>
                                <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                    <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success"
                                        data-bs-toggle="expand"> </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body custom-card-action">
                        <div id="session-device-donut"></div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border border-dashed rounded text-center">
                                    <div class="avatar-text avatar-md bg-gray-200 mb-1 mx-auto">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="fs-12 fw-medium text-muted pt-2 pb-1">Efectivos</div>
                                    <div class="fs-18 fw-bolder text-dark">{{ $permanentEmployees }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border border-dashed rounded text-center">
                                    <div class="avatar-text avatar-md bg-gray-200 mb-1 mx-auto">
                                        <i class="fas fa-business-time"></i>
                                    </div>
                                    <div class="fs-12 fw-medium text-muted pt-2 pb-1">Contratados</div>
                                    <div class="fs-18 fw-bolder text-dark">{{ $contractEmployees }}</div>
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                        <div class="p-3 border border-dashed rounded text-center">
                                            <div class="avatar-text avatar-md bg-gray-200 mb-1 mx-auto">
                                                <i class="feather-smartphone"></i>
                                            </div>
                                            <div class="fs-12 fw-medium text-muted pt-2 pb-1">Mobile Device</div>
                                            <div class="fs-18 fw-bolder text-dark">6.83K</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border border-dashed rounded text-center">
                                            <div class="avatar-text avatar-md bg-gray-200 mb-1 mx-auto">
                                                <i class="feather-tablet"></i>
                                            </div>
                                            <div class="fs-12 fw-medium text-muted pt-2 pb-1">Table Device</div>
                                            <div class="fs-18 fw-bolder text-dark">1.24K</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border border-dashed rounded text-center">
                                            <div class="avatar-text avatar-md bg-gray-200 mb-1 mx-auto">
                                                <i class="feather-compass"></i>
                                            </div>
                                            <div class="fs-12 fw-medium text-muted pt-2 pb-1">Others Device</div>
                                            <div class="fs-18 fw-bolder text-dark">2.47K</div>
                                        </div>
                                    </div> --}}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Funcionários por Categoria (UNICO GRÁFICO com todas as categorias) -->
            <div class="col-xxl-6">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <h5 class="card-title">Funcionários por Categoria</h5>
                        <div class="card-header-action">
                            <div class="card-header-btn">
                                <div data-bs-toggle="tooltip" title="Delete">
                                    <a href="javascript:void(0);" class="avatar-text avatar-xs bg-danger"
                                        data-bs-toggle="remove"> </a>
                                </div>
                                <div data-bs-toggle="tooltip" title="Refresh">
                                    <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning"
                                        data-bs-toggle="refresh"> </a>
                                </div>
                                <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                    <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success"
                                        data-bs-toggle="expand"> </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body custom-card-action">

                        <!-- Gráfico único que recebe todas as categorias -->
                        <div id="allCategoriesChart" style="min-height: 360px;"></div>
                    </div>

                    <div class="card-footer d-md-flex flex-wrap p-4 pt-5 border-top border-gray-5">
                        <!-- Mantido vazio / minimal conforme pedido -->
                    </div>
                </div>
            </div>
            <!-- Tabela de Chefes de Departamento -->
            <div class="col-xxl-12">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <h5 class="card-title">Departamentos</h5>
                        {{-- <div class="card-header-action">
                            <div class="card-header-btn">
                                <div data-bs-toggle="tooltip" title="Maximize/Minimize">
                                    <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success"
                                        data-bs-toggle="expand"></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown"
                                    data-bs-offset="25, 25">
                                    <div data-bs-toggle="tooltip" title="Opções">
                                        <i data-feather="more-vertical"></i>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="{{ route('admin.employees.index') }}" class="dropdown-item"><i
                                            data-feather="users"></i>Ver todos</a>
                                    <a href="javascript:void(0);" class="dropdown-item"><i
                                            data-feather="settings"></i>Configurações</a>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                    <div class="card-body custom-card-action p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr class="border-b">
                                        <th>Nome do Departamento</th>
                                        <th scope="row">Chefe</th>
                                        <th>Total de Funcionários</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($departmentHeads as $item)
                                        <tr>
                                            <td>
                                                <a
                                                    href="{{ route('admin.departments.profile',  $item->department->slug) }}">
                                                    {{ $item->department->title ?? 'Sem Departamento' }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-image">
                                                        <img src="{{ $item->photo ? asset('storage/' . $item->photo) : asset('public/assets/images/avatar/default.png') }}"
                                                            alt="{{ $item->name ?? 'Sem Nome' }}"
                                                            class="img-fluid" />
                                                    </div>
                                                    <a href="{{ route('admin.employees.show', $item->slug) }}">
                                                        <span class="d-block">{{ $item->name ?? 'Sem Nome' }}</span>
                                                        <span
                                                            class="fs-12 d-block fw-normal text-muted">{{ $item->email ?? 'Sem Email' }}</span>
                                                    </a>
                                                </div>
                                            </td>
                                            <td>{{ $item->department->Employee->count() }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Nenhum chefe de departamento
                                                encontrado.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <ul class="list-unstyled d-flex align-items-center gap-2 mb-0 pagination-common-style">
                            <li><a href="javascript:void(0);"><i class="fas fa-arrow-left"></i></a></li>
                            <li><a href="javascript:void(0);" class="active">1</a></li>
                            <li><a href="javascript:void(0);">2</a></li>
                            <li><a href="javascript:void(0);"><i class="fas fa-dot"></i></a></li>
                            <li><a href="javascript:void(0);">8</a></li>
                            <li><a href="javascript:void(0);"><i class="bi bi-arrow-right"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            {{--  @else
                <div class="alert alert-info">

                    <strong>Atenção: </strong>Você tem acesso aos menus gerais do sistema, porém não pode visualizar os
                    dados
                    estatísticos do Painel de Controle.

                </div>
            @endif --}}
        </div>
    </div>
    <script>
        var effectivePercentage = {{ $effectivePercentage }};
        var contractPercentage = {{ $contractPercentage }};
        console.log("Percentagem de Efectivos:", effectivePercentage);
        console.log("Percentagem de Contratados:", contractPercentage);
    </script>
    {{-- scrip que prepara o gráfico de funcionarios por categorias --}}
   {{--  @include('extra._dashboard.employeeTypeGraphic') --}}
    @include('extra._dashboard.allCategoriesGraphic')
@endsection
