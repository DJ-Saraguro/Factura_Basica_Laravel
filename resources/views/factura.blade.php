<!DOCTYPE html>
<html>
<head>
    <title>Factura</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            margin: 0;
            padding: 40px;
        }

        h1, h2 {
            text-align: center;
            color: #00796b;
        }

        form {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background-color: #00796b;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #004d40;
        }

        .resultado {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            margin: 20px auto;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.08);
        }

        .resultado p {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <h1>Formulario de Factura</h1>

    <form action="/factura" method="POST">
        @csrf
        <label>Nombre del Cliente:</label>
        <input type="text" name="cliente" required>

        <label>Nombre del Producto:</label>
        <input type="text" name="producto" required>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" required>

        <label>Precio Unitario:</label>
        <input type="number" name="precio" step="0.01" required>

        <label>Porcentaje de IVA (por defecto 12%):</label>
        <input type="number" name="iva" step="0.01" placeholder="12">

        <button type="submit">Calcular</button>
    </form>

    @if(session('resultado'))
        <div class="resultado">
            <h2>Resultado</h2>
            <p><strong>Cliente:</strong> {{ session('resultado')['cliente'] }}</p>
            <p><strong>Producto:</strong> {{ session('resultado')['producto'] }}</p>
            <p><strong>Cantidad:</strong> {{ session('resultado')['cantidad'] }}</p>
            <p><strong>Precio unitario:</strong> ${{ number_format(session('resultado')['precio'], 2) }}</p>
            <p><strong>Subtotal:</strong> ${{ number_format(session('resultado')['subtotal'], 2) }}</p>
            <p><strong>IVA ({{ session('resultado')['iva'] }}%):</strong> ${{ number_format(session('resultado')['iva_monto'], 2) }}</p>
            <p><strong>Total a pagar:</strong> ${{ number_format(session('resultado')['total'], 2) }}</p>
        </div>
    @endif
</body>
</html>
