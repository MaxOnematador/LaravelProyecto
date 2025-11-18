<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Factura</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            padding: 25px;
            background: #f9f9f9;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 120px;
            margin-bottom: 5px;
        }

        .empresa {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .info {
            margin-top: 15px;
            font-size: 14px;
        }

        .info p {
            margin: 4px 0;
        }

        h3 {
            margin-top: 30px;
            font-size: 18px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }

        th {
            background: #e9e9e9;
            padding: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 13px;
        }

        .totales-box {
            width: 280px;
            float: right;
            margin-top: 25px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .totales-box table td,
        .totales-box table th {
            padding: 10px;
            border: none;
            border-bottom: 1px solid #eee;
        }

        .totales-box table tr:last-child td,
        .totales-box table tr:last-child th {
            border-bottom: none;
        }

        .total-final {
            font-weight: bold;
            font-size: 15px;
        }
    </style>
</head>

<body>

    <div class="header">


        <p class="empresa">{{ $empresa }}</p>
    </div>

    <div class="info">
        <p><strong>Dirección:</strong> {{ $direccion }}</p>
        <p><strong>Cliente:</strong> {{ $cliente }}</p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <p><strong>Fecha:</strong> {{ $fecha }} &nbsp;&nbsp; <strong>Hora:</strong> {{ $hora }}</p>
    </div>

    <h3>Productos</h3>

    <table>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Total</th>
        </tr>

        @foreach ($productos as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format($item->total, 2) }}</td>
            </tr>
        @endforeach
    </table>

    <div class="totales-box">
        <table>
            <tr>
                <th>Subtotal</th>
                <td>${{ $subtotal }}</td>
            </tr>
            <tr>
                <th>IVA (19%)</th>
                <td>${{ $iva }}</td>
            </tr>
            <tr class="total-final">
                <th>Total</th>
                <td>${{ $total }}</td>
            </tr>
        </table>
    </div>

</body>
</html>
