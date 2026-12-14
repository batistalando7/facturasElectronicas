<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmployeeDepartmentUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $employee;
    public $causeOfMobility;
    public $oldDepartment;
    public $newDepartment;

    public function __construct($employee, $oldDepartment, $newDepartment, $causeOfMobility)
    {
        //
        $this->employee = $employee;
        $this->oldDepartment = $oldDepartment;
        $this->newDepartment = $newDepartment;
        $this->causeOfMobility = $causeOfMobility;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject('Atualização de Departamento')
            ->view('extra.emails.employees.departamentUpdated');
    }
}
