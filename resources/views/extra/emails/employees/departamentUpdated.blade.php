<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Atualização de departamento</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <div style="max-width: 600px; background: white; margin: auto; border-radius: 10px; padding: 20px;">
        <h2 style="color: #111;">Olá, {{ $employee->name }}!</h2>
        <p>Você foi movido do departamento {{ $oldDepartment ? $oldDepartment->title : 'N/A' }} para o departamento
            {{ $newDepartment->title }}.</p>

        @if ($causeOfMobility)
            <p><strong>Causa da Mobilidade:</strong> {{ $causeOfMobility }}</p>
        @endif

        <hr style="margin: 20px 0;">
        <p style="font-size: 14px; color: #555;">© {{ date('Y') }} - Gestão de Capital Humano | Todos os direitos
            reservados</p>
    </div>
</body>

</html>
