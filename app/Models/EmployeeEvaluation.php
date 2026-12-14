<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Database\Eloquent\SoftDeletes;

// app/Models/Employeevaluation.php

class Employeevaluation extends Model
{

    use SoftDeletes;

    protected $table = 'employee_evaluations';

    protected $fillable = [
        'employeeId',
        'evaluationDate',
        'evaluator',
        'overallScore',
        'comments',
    ];

    // ⬇️ Adicione este cast:
    protected $casts = [
        'evaluationDate' => 'date',         // agora é um Carbon
        'overallScore'   => 'decimal:2',    // formata automaticamente
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }

    public static function generatePdf(Employeevaluation $evaluation)
    {
        $pdf = PDF::loadView('Employeevaluations.pdf', compact('evaluation'))
                   ->setPaper('a4','portrait');

        return $pdf->stream("Evaluation_{$evaluation->id}.pdf");
    }
}
