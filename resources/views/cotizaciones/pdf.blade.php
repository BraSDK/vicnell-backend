<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cotización {{ $cotizacion->codigo_cotizacion }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 13px; color: #333; line-height: 1.5; }
        .titulo { font-size: 16px; font-weight: bold; text-decoration: underline; margin-bottom: 5px; }
        .subtitulo { font-size: 14px; font-weight: bold; }
        .fecha { margin-bottom: 20px; }
        .datos-cliente { margin-bottom: 25px; }
        .item-titulo { font-weight: bold; font-size: 14px; margin-top: 20px; text-transform: uppercase; }
        .tabla-detalles { width: 100%; margin-left: 20px; margin-bottom: 20px; border-collapse: collapse; }
        .tabla-detalles td { padding: 3px 0; vertical-align: top; }
        .col-label { width: 120px; font-weight: bold; }
        .tabla-precios { width: 100%; margin-left: 20px; margin-top: 10px; border-collapse: collapse; }
        .tabla-precios td, .tabla-precios th { border: 1px solid #ddd; padding: 6px; text-align: center; }
        .tabla-precios th { background-color: #f5f5f5; font-weight: bold; }
        .footer { margin-top: 40px; }
        .firma-caja { margin-top: 60px; text-align: center; width: 250px; float: right; }
        .firma-linea { border-top: 1px solid #000; padding-top: 5px; font-weight: bold; }
    </style>
</head>
<body>

    <!-- CABECERA CON TABLA PARA ALINEAR LOGO Y TÍTULO -->
    <table style="width: 100%; margin-bottom: 30px; border-collapse: collapse;">
        <tr>
            <td style="vertical-align: top; width: 50%;">
                <div class="titulo">COTIZACION</div>
                <div class="subtitulo">{{ $cotizacion->codigo_cotizacion }}</div>
            </td>
            <td style="vertical-align: top; text-align: right; width: 50%;">
                <!-- AQUÍ VA EL LOGO -->
                <img src="{{ public_path('images/logo_vicnell.png') }}" style="max-height: 60px;" alt="Logo Empresa">
            </td>
        </tr>
    </table>

    <div class="fecha">
        Lima, {{ \Carbon\Carbon::parse($cotizacion->created_at)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
    </div>

    <div class="datos-cliente">
        <strong>Sres.</strong><br>
        {{ $cotizacion->cliente->razon_social }}<br>
        <strong>Att.:</strong> {{ $cotizacion->cliente->nombre_contacto ?? 'Área de Compras' }}
    </div>

    <div>
        Estimados Señores:<br>
        Por la presente le hacemos llegar nuestra cotización de:
    </div>

    @php
        // 1. Identificamos qué margen está activo (1, 2 o 3)
        $nivelActivo = $cotizacion->margen_aplicado ?? 3;
        
        // 2. Obtenemos el porcentaje correspondiente a ese nivel
        $columnaPorcentaje = 'porcentaje_margen_' . $nivelActivo;
        $porcentajeAplicado = $cotizacion->$columnaPorcentaje;

        // 3. Creamos el multiplicador (Ej: 33% -> 1.33)
        $factorGanancia = 1 + ($porcentajeAplicado / 100);
        
        // 4. Obtenemos el Total Final guardado en BD
        $columnaTotal = 'total_margen_' . $nivelActivo;
        $totalVentaFinal = $cotizacion->$columnaTotal;
    @endphp

    @foreach($cotizacion->detalles as $index => $detalle)
    <div class="item-titulo">
        {{ $index + 1 }}.- {{ $detalle->descripcion_elemento }}
    </div>
    
    <table class="tabla-detalles">
        <tr>
            <td class="col-label">Tipo:</td>
            <td>{{ $detalle->tipo_item === 'medida_material' ? 'Material / Insumo' : 'Servicio / Maquila' }}</td>
        </tr>
    </table>

    <table class="tabla-precios">
        <thead>
            <tr>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Calculamos el precio de VENTA ocultando el costo base del proveedor
                $precioUnitarioVenta = $detalle->costo_unitario_proveedor * $factorGanancia;
                $subtotalVenta = $detalle->subtotal_proveedor * $factorGanancia;
            @endphp
            <tr>
                <td>{{ $detalle->cantidad }} unid.</td>
                <td>S/ {{ number_format($precioUnitarioVenta, 2) }}</td>
                <td>S/ {{ number_format($subtotalVenta, 2) }}</td>
            </tr>
        </tbody>
    </table>
    @endforeach

    <div class="footer">
        <table class="tabla-detalles" style="margin-left: 0;">
            <tr>
                <td class="col-label">IMPUESTOS (18%) :</td>
                <td>{{ $cotizacion->incluye_igv ? 'Incluidos' : 'No Incluidos' }}</td>
            </tr>
            <tr>
                <td class="col-label">TIEMPO DE ENTREGA:</td>
                <td>{{ $cotizacion->tiempo_entrega_dias }} días útiles</td>
            </tr>
            <tr>
                <td class="col-label">VALOR TOTAL:</td>
                <!-- AQUÍ MOSTRAMOS EL TOTAL CON LA GANANCIA YA APLICADA -->
                <td><strong>S/ {{ number_format($totalVentaFinal, 2) }}</strong></td>
            </tr>
        </table>

        <br>
        Esperando su pronta respuesta, cordialmente,
    </div>

    <div class="firma-caja">
        <!-- AQUÍ VA LA FIRMA -->
        <img src="{{ public_path('images/firma_vicnell.png') }}" style="max-width: 180px; max-height: 100px;" alt="Firma Autorizada">
        <div class="firma-linea">
            Dpto. de Ventas<br>VICNELL
        </div>
    </div>

</body>
</html>