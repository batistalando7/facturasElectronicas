{{-- resources/views/errors/403.blade.php --}}
@extends('layouts.app')

@section('title', 'Acesso Negado')

@section('content')




    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css')}}">
    <!--! END: Bootstrap CSS-->

    <!--! BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/theme.min.css')}}">

    <!--! ================================================================ !-->
    <!--! [Start] Main Content !-->
    <!--! ================================================================ !-->
    <main class="auth-minimal-wrapper">
        <div class="auth-minimal-inner">
            <div class="minimal-card-wrapper">
                <div class="card mb-4 mt-5 mx-4 mx-sm-0 position-relative">
                    <div
                        class="wd-50 bg-white p-2 rounded-circle shadow-lg position-absolute translate-middle top-0 start-50">
                        <img src="{{ asset('assets/images/infosiFavicon.png') }}" alt="" class="img-fluid">
                    </div>
                    <div class="card-body p-sm-5 text-center">
                        <h2 class="fw-bolder mb-4" style="font-size: 120px">4<span class="text-danger">0</span>3</h2>
                        <h4 class="fw-bold mb-2">Não tem permissão</h4>
                        <p class="fs-12 fw-medium text-muted">Desculpe, você não tem permissão para acessar esta página.
                        </p>
                        <div class="mt-5">
                            <a onclick="window.history.back();" class="btn btn-light-brand w-100">Voltar à página anterior</a>
                        </div>
                        <div class="mt-5">
                            <a class="dropdown-item" href="/login"
                                onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                                {{ __('Termirar Sessão') }}
                            </a>
                        </div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </main>

@endsection
