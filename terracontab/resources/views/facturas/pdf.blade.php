<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura {{ $factura->numero }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .box { border: 1px solid #000; padding: 10px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .right { text-align: right; }
    </style>
</head>
<body>

<div class="header">
    <h2>FACTURA</h2>
    <strong>N° {{ $factura->numero }}</strong>
</div>

<div class="box">
    <strong>Cliente:</strong> {{ $factura->cliente }}<br>
    <strong>Cédula:</strong> {{ $factura->cedula ?? '-' }}<br>
    <strong>Terreno:</strong> {{ $factura->terreno ?? '-' }}<br>
    <strong>Fecha:</strong> {{ $factura->fecha_emision }}
</div>

<table>
    <thead>
        <tr>
            <th>Descripción</th>
            <th class="right">Valor</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Pago de cuota</td>
            <td class="right">${{ number_format($factura->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td class="right"><strong>IVA</strong></td>
            <td class="right">${{ number_format($factura->iva, 2) }}</td>
        </tr>
        <tr>
            <td class="right"><strong>Total</strong></td>
            <td class="right"><strong>${{ number_format($factura->total, 2) }}</strong></td>
        </tr>
    </tbody>
</table>

</body>
</html>
