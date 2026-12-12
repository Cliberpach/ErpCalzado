<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>{{ $tituloDocumento ?? "PEDIDO" }}</title>
        <style>
            @page { margin: 8px 10px; }

            body {
                font-family: Arial, Helvetica, sans-serif;
                font-size: 8px;
                color: black;
                margin: 0;
            }

            .centro { text-align: center; }
            .der    { text-align: right; }
            .m-0    { margin: 0; }
            .negrita { font-weight: bold; }

            .logo {
                width: 55%;
                height: 55px;
                margin-bottom: 4px;
            }

            .caja-numero {
                border: 1px solid #8f8f8f;
                padding: 4px 0;
                margin: 6px 0;
            }

            .separador {
                border-top: 1px dashed black;
                margin: 4px 0;
            }

            table { width: 100%; border-collapse: collapse; }
            td    { vertical-align: top; padding: 1px 0; }

            .item-nombre { font-weight: bold; padding-top: 4px; }

            .tallas td {
                border: 1px solid #8f8f8f;
                text-align: center;
                padding: 1px;
                font-size: 8px;
            }

            .tallas .cab { background-color: #eeeeee; font-weight: bold; }

            .totales td { font-size: 9px; padding: 1px 0; }
            .totales .total td { font-size: 10px; font-weight: bold; }
        </style>
    </head>

    <body>
        <div class="centro">
            @if ($empresa->ruta_logo)
                <img src="{{ storage_path('app/public/' . preg_replace('#^public/#', '', $empresa->ruta_logo)) }}" class="logo">
            @endif
            <p class="m-0 negrita">{{ $empresa->razon_social }}</p>
            <p class="m-0">RUC {{ $empresa->ruc }}</p>
            <p class="m-0">{{ $empresa->direccion_fiscal }}</p>
            <div class="caja-numero">
                <p class="m-0 negrita">PEDIDO</p>
                <p class="m-0 negrita">{{ 'PE-' . $pedido->id }}</p>
            </div>
        </div>

        <table>
            <tr><td style="width: 32%;">FECHA</td><td>: {{ getFechaFormato($pedido->fecha_registro, 'd/m/Y') }}</td></tr>
            <tr><td>F. PROPUESTA</td><td>: {{ getFechaFormato($pedido->fecha_propuesta, 'd/m/Y') }}</td></tr>
            <tr><td>CLIENTE</td><td>: {{ $pedido->cliente_nombre }}</td></tr>
            <tr><td>{{ strtoupper(optional($pedido->cliente)->tipo_documento) }}</td><td>: {{ optional($pedido->cliente)->documento }}</td></tr>
            <tr><td>TELÉFONO</td><td>: {{ optional($pedido->cliente)->telefono_movil }}</td></tr>
            <tr><td>ATENDIDO POR</td><td>: {{ $vendedor_nombre }}</td></tr>
        </table>

        <div class="separador"></div>

        @php
            $totalPares    = 0;
            $subtotalItems = 0;
            // Orden de las tallas del sistema (id), para pintar cada producto igual que en el A4.
            $ordenTallas   = $tallas->pluck('id')->flip();
        @endphp

        @foreach ($detalles as $item)
            @php
                $porTalla = [];
                foreach ($item['tallas'] as $it) {
                    $clave = $it['talla_id'];
                    if (!isset($porTalla[$clave])) {
                        $porTalla[$clave] = ['nombre' => $it['talla_nombre'], 'cantidad' => 0];
                    }
                    $porTalla[$clave]['cantidad'] += (int) $it['cantidad'];
                }
                uksort($porTalla, function ($a, $b) use ($ordenTallas) {
                    return ($ordenTallas[$a] ?? PHP_INT_MAX) <=> ($ordenTallas[$b] ?? PHP_INT_MAX);
                });
                $grupos = array_chunk($porTalla, 8, true);
                $totalPares    += (int) $item['cantidad_total'];
                $subtotalItems += $item['subtotal'];
            @endphp

            <div class="item-nombre">{{ $item['modelo_nombre'] . ' - ' . $item['producto_nombre'] . ' / ' . $item['color_nombre'] }}</div>
            @foreach ($grupos as $grupo)
                <table class="tallas" style="margin-top: 2px;">
                    <tr class="cab">
                        @foreach ($grupo as $t)
                            <td>{{ $t['nombre'] }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach ($grupo as $t)
                            <td>{{ $t['cantidad'] }}</td>
                        @endforeach
                    </tr>
                </table>
            @endforeach
            <table>
                <tr>
                    <td>{{ (int) $item['cantidad_total'] }} PARES x {{ number_format($item['precio_unitario_nuevo'], 2) }}</td>
                    <td class="der negrita">{{ number_format($item['subtotal'], 2) }}</td>
                </tr>
            </table>
        @endforeach

        <div class="separador"></div>

        <table class="totales">
            <tr><td>TOTAL PARES</td><td class="der negrita">{{ $totalPares }}</td></tr>
            <tr><td>SUBTOTAL</td><td class="der">{{ number_format($subtotalItems, 2) }}</td></tr>
            @if ($pedido->monto_embalaje != 0)
                <tr><td>EMBALAJE</td><td class="der">{{ number_format($pedido->monto_embalaje, 2) }}</td></tr>
            @endif
            @if ($pedido->monto_envio != 0)
                <tr><td>ENVÍO</td><td class="der">{{ number_format($pedido->monto_envio, 2) }}</td></tr>
            @endif
            @if ($pedido->monto_descuento != 0)
                <tr><td>DESCUENTO</td><td class="der">-{{ number_format($pedido->monto_descuento, 2) }}</td></tr>
            @endif
            <tr class="total"><td>TOTAL S/.</td><td class="der">{{ number_format($pedido->total_pagar, 2) }}</td></tr>
        </table>

        @if ($empresa->bancos && count($empresa->bancos))
            <div class="separador"></div>
            @foreach ($empresa->bancos as $banco)
                <p class="m-0"><b>{{ strtoupper($banco->descripcion) }}</b> {{ $banco->tipo_moneda }} N° {{ $banco->num_cuenta }} CCI {{ $banco->cci }}</p>
            @endforeach
        @endif
    </body>
</html>
