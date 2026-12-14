@extends('layouts.pdf')
<style>
    body {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        margin: 20px;
       /*  background-color: #f4f4f4; */
        color: #333;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .header {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
    }

    .photo {
        flex: 0 0 200px;
        margin-right: 20px;
    }

    .photo img {
        width: 100%;
        height: auto;
        border-radius: 50%;
        border: 2px solid #ccc;
    }

    .personal-data {
        flex: 1;
    }

    .personal-data h1 {
        margin-top: 0;
    }

    .section {
        margin-bottom: 20px;
    }

    .section h2 {
        border-bottom: 2px solid #ffa600;
        padding-bottom: 5px;
        margin-bottom: 10px;
    }

    ul {
        list-style-type: disc;
        padding-left: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    table th,
    table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    table th {
        background-color: #f2f2f2;
    }
</style>
@section('pdfTitle', 'Ficha do Funcionário')

@section('titleSection')
    <h4>Ficha do Funcionário</h4>
    <p><strong>Nome:</strong> <ins>{{ $employee->name }}</ins></p>
@endsection

@section('contentTable')
    {{-- Foto no PDF --}}
    @if ($employee->photo)
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="{{ public_path('storage/' . $employee->photo) }}"
                style="width:120px; height:120px; object-fit:cover; border-radius:60px;">
        </div>
    @endif
    {{-- <h1>{{ $employee->department }}</h1> --}}
    <div class="section">
        <h2>Departamento Actual e Histórico</h2>
        <ul>
            <li><strong>Departamento Actual:</strong> {{ $employee->department->title ?? '-' }} (desde 01/01/2020)
            </li>
            {{-- @if ($employee->mmobility)
                    @foreach ($employee->department as $item)
                    <li>{{ $item->title }} ({{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }} )</li>
                    @endforeach
                @endif --}}
            {{-- <li>Departamento de Marketing (01/01/2010 a 31/12/2014)</li> --}}
        </ul>
    </div>

    <div class="section">
        <h2>Cargos Ocupados</h2>
        <ul>
            @if($employee->positionHistories->isNotEmpty())
                @foreach ($employee->positionHistories as $item)
                    <li>{{ $item->position->name }} ({{ \Carbon\Carbon::parse($item->startDate)->format('d/m/Y') }} a {{ $item->endDate ? \Carbon\Carbon::parse($item->endDate)->format('d/m/Y') : 'Presente' }})</li>
                @endforeach
            @else
                <li>Nenhuma informação registrada</li>  
            @endif
        </ul>
    </div>

    <div class="section">
        <h2>Férias</h2>
        <ul>
            @if ($employee->vacation->isNotEmpty())
                @foreach ($employee->vacation as $item)
                    <li>{{ \Carbon\Carbon::parse($item->created_at)->format('Y') }}: 15 dias (01/07/2023 a
                        15/07/2023)</li>
                @endforeach
            @else
                <li>Nenhuma informação registrada</li>
            @endif
            {{-- <li>2023: 15 dias (01/07/2023 a 15/07/2023)</li>
                <li>2022: 30 dias (01/06/2022 a 30/06/2022)</li>
                <li>2021: 20 dias (15/08/2021 a 04/09/2021)</li> --}}
        </ul>
    </div>

    <div class="section">
        <h2>Licenças</h2>
        <ul>
            @if ($employee->leaveRequest->isNotEmpty())
                @foreach ($employee->leaveRequest as $item)
                    <li>Licença {{ $item->leaveType->name }}: {{ $item->duration }} dias</li>
                @endforeach
            @else
                <li>nenhuma informação registrada</li>
            @endif
            {{-- <li>Licença Médica: 10 dias (05/03/2022 a 14/03/2022)</li>
                <li>Licença Paternidade: 5 dias (20/11/2018 a 24/11/2018)</li> --}}
        </ul>
    </div>

    <div class="section">
        <h2>Mobilidade</h2>
        <p>Transferências internas ou mudanças de localização:</p>
        <ul>
            @if (isset($employee->mobilities))
                @foreach ($employee->mobilities as $item)
                    <li>Transferido de {{ $item->oldDepartment->title }} para {{ $item->newDepartment->title }}
                        ({{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }})
                    </li>
                @endforeach
            @else
                <li>Nenhuma mobilidade registrada</li>
            @endif
        </ul>
    </div>

    <div class="section">
        <h2>Destacamentos</h2>
        <p>Períodos de destacamento para projetos especiais:</p>
        <ul>
            @if (isset($employee->secondments))
                @foreach ($employee->secondments as $item)
                    <li>
                        Destaque para {{ $item->destiny }}
                        ({{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}) <br>
                        <small>Motivo: {{ $item->reason }}</small>
                    </li>
                @endforeach
            @else
                <li>Nenhum destaque registrado</li>
            @endif
            {{-- <li>Projeto Internacional: 3 meses (01/04/2017 a 30/06/2017)</li>
                <li>Destacamento Regional: 1 mês (15/09/2021 a 14/10/2021)</li> --}}
        </ul>
    </div>

    <div class="section">
        <h2>Trabalhos Extras</h2>
        <ul>
            @if ($employee->extraJobs->isNotEmpty())
                @foreach ($employee->extraJobs as $item)
                    <li>{{ $item->title }} ({{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }})</li>
                    <small>Recebeu: {{ number_format($item->pivot->assignedValue, 2, ',', '.') }} Kz</small>
                @endforeach
            @else
                <li>Nenhum destaque registrado</li>
            @endif
            {{-- <li>Horas extras: 50 horas em 2023</li>
                <li>Projetos adicionais: Consultoria interna em 2022 (20 horas)</li> --}}
        </ul>
    </div>
    
    <div class="section">
        <h2>Missão de Serviço</h2>
        <ul>
            @if ($employee->serviceMissions)
                @foreach ($employee->serviceMissions as $item)
                    <li>{{ $item->title }} ({{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }})</li>
                    <small>Recebeu: {{ number_format($item->pivot->assignedValue, 2, ',', '.') }} Kz</small>
                @endforeach
            @else
                <li>Nenhum destaque registrado</li>
            @endif
        </ul>
    </div>
    
    <div class="section">
        <h2>Meios Atribuídos</h2>
        <ul>
            @if ($employee->resourceAssignments)
                @foreach ($employee->resourceAssignments as $item)
                    <li>{{ $item->vehicle->brand }} - {{ $item->vehicle->model }} - {{ $item->vehicle->plate }}</li>
                    <small>Período: ({{ \Carbon\Carbon::parse($item->start_date)->format('d/m/Y') }}) até {{ \Carbon\Carbon::parse($item->end_date)->format('d/m/Y') }}</small>
                @endforeach
            @else
                <li>Nenhum destaque registrado</li>
            @endif
            {{-- <li>Horas extras: 50 horas em 2023</li>
                <li>Projetos adicionais: Consultoria interna em 2022 (20 horas)</li> --}}
        </ul>
    </div>

    <div class="section">
        <h2>Mapa de Efetividade (Faltas e Presenças)</h2>
        @if ($employee->records)
            <table>
                <thead>
                    <tr>
                        {{-- <th>Ano</th> --}}
                        <th>Dias Trabalhados</th>
                        <th>Faltas Justificadas</th>
                        <th>Faltas Injustificadas</th>
                        <th>Presenças Totais</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        {{-- <td>NA</td> --}}
                        <td>{{ $employee->totalWeekDays }}</td>
                        <td>{{ $employee->justifiedDays }}</td>
                        <td>{{ $employee->injustifiedDays }}</td>
                        <td>{{ $employee->presences }}</td>
                    </tr>
                    {{-- <tr>
                        <td>2022</td>
                        <td>240</td>
                        <td>10</td>
                        <td>2</td>
                        <td>252</td>
                    </tr>
                    <tr>
                        <td>2021</td>
                        <td>245</td>
                        <td>8</td>
                        <td>1</td>
                        <td>254</td>
                    </tr> --}}
                    <!-- Adicione mais linhas conforme necessário para o período completo -->
                </tbody>
            </table>
        @else
            <li>Nenhuma informação registrado</li>
        @endif
    </div>

    <div class="section">
        <h2>Último Salário Pago</h2>
        @if ($employee->salaryPayments->isNotEmpty())
            @foreach ($employee->salaryPayments as $p)
                <p><strong>Valor:</strong> {{ number_format($p->salaryAmount, 2, ',', '.') }}</p>
                <p><strong>Data do Pagamento:</strong>
                    {{ \Carbon\Carbon::parse($p->workMonth)->translatedFormat('F/Y') }}</p>
            @endforeach
        @else
        <li>Nenhuma informação Registrado</li>
        @endif
    </div>
    {{-- <table>
    <tbody>
      <tr>
        <th>E-mail</th>
        <td>{{ $employee->email }}</td>
      </tr>
      <tr>
        <th>Telefone</th>
        <td>
          @if ($employee->phone_code) {{ $employee->phone_code }} @endif {{ $employee->mobile }}
        </td>
      </tr>
      <tr>
        <th>Bilhete de Identidade</th>
        <td>{{ $employee->bi }}</td>
      </tr>
      <tr>
        <th>Data de Nascimento</th>
        <td>{{ \Carbon\Carbon::parse($employee->birth_date)->format("d-m-Y") }}</td>
      </tr>
      <tr>
        <th>Departamento</th>
        <td>{{ $employee->department->title ?? "-" }}</td>
      </tr>
      <tr>
        <th>Cargo</th>
        <td>{{ $employee->position->name ?? "-" }}</td>
      </tr>
      <tr>
        <th>Tipo de Funcionário</th>
        <td>{{ $employee->employeeType->name ?? "-" }}</td>
      </tr>
      <tr>
        <th>Categoria do Funcionário</th>
        <td>{{ $employee->employeeCategory->name ?? "-" }}</td>
      </tr>
      <tr>
        <th>Nacionalidade</th>
        <td>{{ $employee->nationality }}</td>
      </tr>
      <tr>
        <th>Gênero</th>
        <td>{{ $employee->gender }}</td>
      </tr>
      <tr>
        <th>IBAN</th>
        <td>{{ $employee->iban ?? "-" }}</td>
      </tr>
      @php
        use App\Models\SalaryPayment;
        $last = SalaryPayment::where("employeeId", $employee->id)
                 ->orderByDesc("paymentDate")->first();
      @endphp
      <tr>
        <th>Último Salário</th>
        <td>
          @if ($last) {{ number_format($last->salaryAmount, 2, ",", ".") }}
          @else - @endif
        </td>
      </tr>
      <tr>
        <th>Data do Último Pagamento</th>
        <td>
          @if ($last) {{ \Carbon\Carbon::parse($last->paymentDate)->format("d-m-Y") }}
          @else - @endif
        </td>
      </tr>
    </tbody>
  </table> --}}
@endsection
