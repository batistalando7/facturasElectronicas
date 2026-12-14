@extends('layouts.settings')
@section('title', 'Novo Pedido de Férias')
@section('content')
    <!-- [ Main Content ] start -->
    <div class="main-content d-flex">
        {{-- sidebar --}}
        @include('components.settingSidebar')

        <!-- [ Main Area  ] start -->
        <div class="content-area" data-scrollbar-target="#psScrollbarInit">
            <div class="content-area-header bg-white sticky-top">
                <div class="page-header-left">
                    <a href="javascript:void(0);" class="app-sidebar-open-trigger me-2">
                        <i class="feather-align-left fs-24"></i>
                    </a>
                </div>
                {{-- <div class="page-header-right ms-auto">
                    <div class="d-flex align-items-center gap-3 page-header-right-items-wrapper">
                        <a href="javascript:void(0);" class="text-danger">Cancel</a>
                        <a href="javascript:void(0);" class="btn btn-outline-primary" onclick="settingForm()">
                            <i class="feather-save me-2"></i>
                            <span>Salvar</span>
                        </a>
                    </div>
                </div> --}}
            </div>
            <div class="content-area-body">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="row">
                            @if ($setting)
                                <form method="POST" id="settingForm"
                                    action="{{ route('admin.settings.update', $setting->slug) }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    @include('forms._formConfig.index')
                                </form>
                            @else
                                <form method="POST" id="settingForm"
                                    action="{{ route('admin.settings.store') }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                    @include('forms._formConfig.index')
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Footer ] end -->
        </div>
        <!-- [ Content Area ] end -->
    </div>
    <!-- [ Main Content ] end -->

    <script>
        function settingForm() {
            document.getElementById('settingForm').submit();
        }
    </script>
@endsection
