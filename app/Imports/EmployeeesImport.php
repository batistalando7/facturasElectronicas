<?php

namespace App\Imports;

use App\Models\Course;
use App\Models\Department;
use App\Models\EmployeeCategory;
use App\Models\Employee;
use App\Models\EmployeeType;
use App\Models\Position;
use App\Models\Role;
use App\Models\Specialty;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class employeesImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {

        // Comparar se o departamento proveniente do doc excel
        // é igual à algum departamento na BD
        // e pegar somente o id caso for true
        $departments = Department::all();
        $formatDepartment = null;

        foreach ($departments as $item) {
            if (trim($row['departamento'] === $item->title)) {
                $formatDepartment = $item->id;
                break;
            }
        }

        // Comparar se o cargo proveniente do doc excel
        // é igual à algum cargo na BD
        // e pegar somente o id caso for true
        $positions = Position::all();
        $formatPosition = null;

        foreach ($positions as $item) {
            if (trim($row['cargo'] === $item->name)) {
                $formatPosition = $item->id;
                break;
            }
        }

        // Comparar se a especialidade proveniente do doc excel
        // é igual à algum especialidade na BD
        // e pegar somente o id caso for true
        /* $specialities = Specialty::all();
        $formatSpeciality = null;

        foreach($specialities as $item){
            if(trim($row['especialidade'] === $item->name)){
                $formatSpeciality = $item->id;
                break;
            }
        } */

        // Comparar se a função proveniente do doc excel
        // é igual à algum função na BD
        // e pegar somente o id caso for true
        /* $roles = Role::all();
        $formatRole = null;

        foreach ($roles as $item) {
            if (trim($row['funcao'] === $item->name)) {
                $formatRole = $item->id;
                break;
            }
        } */

        // Comparar se o tipo de funcionário proveniente do doc excel
        // é igual à algum tipo de funcionário na BD
        // e pegar somente o id caso for true
        /* $employeeTypes = EmployeeType::all();
        $formatET = null;

        foreach($employeeTypes as $item){
            if(trim($row['tipo_de_funcionario'] === $item->name)){
                $formatET = $item->id;
                break;
            }
        } */

        // Comparar se a categoria do funcionário proveniente do doc excel
        // é igual à algum categoria do funcionário na BD
        // e pegar somente o id caso for true
        /* $employeeCategories = EmployeeCategory::all();
        $formatCategory = null;

        foreach($employeeCategories as $item){
            if(trim($row['categoria'] === $item->name)){
                $formatCategory = $item->id;
                break;
            }
        } */

        // Comparar se o curso proveniente do doc excel
        // é igual à algum curso na BD
        // e pegar somente o id caso for true
        $courses = Course::all();
        $formatCourse = null;

        foreach ($courses as $item) {
            if (trim($row['curso'] === $item->name)) {
                $formatCourse = $item->id;
                break;
            }
        }

        return new Employee([
            'id' => $row['id'],
            'employmentStatus' => $row['estado_do_funcionario'],
            'name' => $row['nome_completo'],
            'address' => $row['endereco'],
            'mobile' => $row['contacto'],
            'birth_date' => $row['data_de_nascimento'],
            'nationality' => $row['nacionalidade'],
            'gender' => $row['genero'],
            'entry_date' => $row['data_de_admissao'],
            'bi' => $row['bi'],
            'processNumber' => $row['processo'],
            'email' => $row['email'],
            'iban' => $row['iban'],
            'academicLevel' => $row['nivel_academico'],
            'departmentId' => $formatDepartment,
            'positionId' => $formatPosition,
            /* 'specialityId' => $formatSpeciality,
            'roleId' => $formatRole,
            'employeeTypeId' => $formatET,
            'employeeCategoryId' => $formatCategory, */
            'courseId' => $formatCourse,
        ]);
    }
}
