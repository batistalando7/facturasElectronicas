@extends('layouts.merge.admin')
@section('title', 'Criar Administrador')
@section('content')

    {{-- <div class="card mt-4 mt-4 shadow">
  <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
    <span><i class="fas fa-plus-circle me-2"></i>Novo Administrador</span>
    <a href="{{ route('admin.user.index') }}" class="btn btn-outline-light btn-sm" title="Voltar">
      <i class="fa-solid fa-list"></i>
    </a>
  </div>

  <div class="card-body">
    <div class="row justify-content-center">
      <div class="col-md-10"> --}}
    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Utilizadores</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">Adicionar novo Utilizador</li>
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
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-primary">
                        <i class="feather-list"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- [ page-header ] end -->
    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body lead-status">
                        <div class="mb-5 d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold mb-0 me-4">
                                <span class="d-block mb-2">Adicionar Novo Utilizador :</span>
                                <span class="fs-12 fw-normal text-muted text-truncate-1-line">O preenchimento de todos os campos
                                     é obrigatório</span>
                            </h5>
                            {{-- <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">Adicionar Utilizador</a> --}}
                        </div>
                        <div class="row">
                            <form method="POST" action="{{ route('admin.user.store') }}" enctype="multipart/form-data">
                                @csrf

                                @include('forms._formUser.index')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
