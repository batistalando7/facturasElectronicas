<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Resposta ao Pedido de Aposentadoria</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <div style="max-width: 600px; background: white; margin: auto; border-radius: 10px; padding: 20px;">
        <h2 style="color: #111;">Olá, {{ $retirement->employee->name }}!</h2>
        <p>É com enorme prazer que informámos que o seu pedido de aposentadoria foi aceite pelo seu chefe de departamento.</p>
        <p>Aguarde pelo recebimento da sua guia de aposentadoria, para que possa desfrutá-la do melhor modo.</p>

        <hr style="margin: 20px 0;">
        <p style="font-size: 14px; color: #555;">© {{ date('Y') }} - Gestão de Capital Humano | Todos os direitos
            reservados</p>
    </div>
</body>

</html>
