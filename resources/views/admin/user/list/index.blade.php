@extends('layouts.merge.admin')
@section('title', 'Administradores')
@section('content')

    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Utilizadores</h5>
            </div>
            <ul class="breadcrumb">

                <li class="breadcrumb-item">Todos os Utilizadores</li>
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
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <a href="{{ route('admin.user.create') }}" class="btn btn-outline-primary" title="Adicionar Novo">
                        <i class="fas fa-plus-circle me-2"></i> Adicionar Utilizador
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- [ page-header ] end -->


    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table id="leadList" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nome</th>
                                        <th>Email</th>
                                        <th>Nivel de Acesso</th>
                                        <th>Acções</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td><a href="{{ route('admin.user.show', $item->slug) }}">{{ $item->name }}</a></td>
                                            <td>{{ $item->email }}</td>
                                            <td>
                                                @switch($item->role)
                                                    @case('admin')
                                                        Administrador
                                                    @break

                                                    @case('departmentHead')
                                                        Chefe de Departamento
                                                    @break

                                                    @case('employee')
                                                        Funcionário
                                                    @break

                                                    @default
                                                        {{ ucfirst($item->role) }}
                                                @endswitch
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <a href="javascript:void(0)" class="avatar-text avatar-md"
                                                        data-bs-toggle="dropdown" data-bs-offset="0,21">
                                                        <i class="feather feather-more-horizontal"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a href="{{ route('admin.user.show', $item->slug) }}"
                                                                class="dropdown-item">
                                                                <i class="fas fa-eye"></i> Detalhes
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('admin.user.edit', $item->slug) }}"
                                                                class="dropdown-item">
                                                                <i class="fas fa-pencil"></i>Editar
                                                            </a>
                                                        </li>
                                                        @if ($item->role == 'employee')
                                                            <li>
                                                                <a href="{{ route('admin.user.contract', $item->slug) }}"
                                                                    type="submit" class="dropdown-item"
                                                                    title="Gerar Contrato" target="_blank">
                                                                    <i class="fas fa-file-pdf"></i> Baixar Contrato
                                                                </a>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <form action="{{ route('admin.user.destroy', $item->slug) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class=" dropdown-item" title="Apagar"
                                                                    onclick="return confirm('Tem certeza?')">
                                                                    <i class="fas fa-trash"></i>Deletar
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
