<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura Generada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e3f2fd);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #343a40;
        }

        .factura-container {
            max-width: 650px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h2 {
            color: #198754;
            margin-bottom: 30px;
        }

        .list-group-item {
            border: none;
            padding: 12px 20px;
            border-bottom: 1px solid #dee2e6;
            background-color: #fefefe;
            font-size: 1.05rem;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .total {
            font-weight: bold;
            font-size: 1.25rem;
            color: #dc3545;
        }

        .btn-custom {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-custom:hover {
            background-color: #0b5ed7;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 0.9rem;
            color: #6c757d;
        }

    </style>
</head>
<body class="py-5">
    <div class="factura-container">
        <h2 class="text-center">Factura Generada</h2>

        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Cliente:</strong> {{ $nombre_cliente }}</li>
            <li class="list-group-item"><strong>Producto:</strong> {{ $nombre_producto }}</li>
            <li class="list-group-item"><strong>Cantidad:</strong> {{ $cantidad }}</li>
            <li class="list-group-item"><strong>Precio Unitario:</strong> ${{ number_format($precio_unitario, 2) }}</li>
            <li class="list-group-item"><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</li>
            <li class="list-group-item"><strong>IVA ({{ $iva_porcentaje }}%):</strong> ${{ number_format($iva_valor, 2) }}</li>
            <li class="list-group-item total"><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</li>
        </ul>

        <div class="text-center">
            <a href="{{ url('/factura') }}" class="btn btn-custom">Nueva Factura</a>
        </div>

        <div class="footer mt-4">
            &copy; {{ date('Y') }} Sistema de Facturación - Laravel
        </div>
    </div>
</body>
</html>
