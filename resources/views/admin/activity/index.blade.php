@extends('layouts.merge.admin')
@section('title', 'Actividades')
@section('content')

    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Logs de actividades</h5>
            </div>
            <ul class="breadcrumb">

                <li class="breadcrumb-item">Todos os logs</li>
            </ul>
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
                                        <th>Data e hora</th>
                                        <th>Utilizador</th>
                                        <th>Evento</th>
                                        <th>Descrição</th>
                                        <th>Registo relacionado</th>
                                        <th>Detalhes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activities as $activity)
                                        <tr>
                                            <td>{{ $activity->id }}</td>
                                            <td>
                                                {{ optional($activity->created_at)->format('d/m/Y H:i:s') ?? '-' }}
                                            </td>
                                            <td>{{ optional($activity->causer)->name ?? optional($activity->user ?? null)->name ?? '-' }}</td>
                                            <td>{{ $activity->event ?? $activity->log_name ?? '-' }}</td>
                                            <td>{{ $activity->description ?? '-' }}</td>
                                            <td>
                                                @if ($activity->subject_type)
                                                    {{ class_basename($activity->subject_type) }} #{{ $activity->subject_id ?? '-' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if (!empty($activity->properties))
                                                    <details>
                                                        <summary>Ver detalhes</summary>
                                                        <pre class="mb-0 mt-2">{{ json_encode($activity->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                    </details>
                                                @else
                                                    -
                                                @endif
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
