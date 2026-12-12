<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>{{ $tituloDocumento ?? "PEDIDO" }}</title>
        <link rel="icon" href="{{ base_path() . '/img/siscom.ico' }}" />
        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
                color: black;
            }

            .cabecera{
                width: 100%;
                position: relative;
                height: 100px;
                max-height: 150px;
            }

            .logo {
                width: 30%;
                position: absolute;
                left: 0%;
            }

            .logo .logo-img
            {
                position: relative;
                width: 95%;
                margin-right: 5%;
                height: 90px;
            }

            .img-fluid {
                width: 100%;
                height: 100%;
            }

            .empresa {
                width: 40%;
                position: absolute;
                left: 30%;
            }

            .empresa .empresa-info {
                position: relative;
                width: 100%;
            }

            .nombre-empresa {
                font-size: 16px;
            }

            .ruc-empresa {
                font-size: 15px;
            }

            .direccion-empresa {
                font-size: 12px;
            }

            .text-info-empresa {
                font-size: 12px;
            }

            .comprobante {
                width: 30%;
                position: absolute;
                left: 70%;
            }

            .comprobante .comprobante-info {
                position: relative;
                width: 100%;
                display: flex;
                align-content: center;
                align-items: center;
                text-align: center;
            }

            .numero-cotizacion {
                margin: 1px;
                padding-top: 20px;
                padding-bottom: 20px;
                border: 2px solid #52BE80;
                font-size: 14px;
            }

            .nombre-cotizacion{
                margin-top: 5px;
                margin-bottom: 5px;
                margin-left: 0px;
                margin-right: 0px;
                width: 100%;
                background-color: #7DCEA0 ;
            }

            .logos-empresas {
                width: 100%;
                height: 105px;
            }

            .img-logo {
                width: 95%;
                height: 100px;
            }

            .logo-empresa {
                width: 14.2%;
                float: left;
            }

            .informacion{
                width: 100%;
                position: relative;
                border: 2px solid #52BE80;
            }

            .tbl-informacion {
                width: 100%;
                font-size: 12px;
            }

            .cuerpo{
                width: 100%;
                position: relative;
                /* border: 1px solid red; */

            }

            .tbl-detalles {
                width: 100%;
                font-size: 12px;
            }

            .tbl-detalles thead{
                border-top: 2px solid #52BE80;
                border-left: 2px solid #52BE80;
                border-right: 2px solid #52BE80;
            }

            .tbl-detalles tbody{
                border-top: 2px solid #52BE80;
                border-bottom: 2px solid #52BE80;
                border-left: 2px solid #52BE80;
                border-right: 2px solid #52BE80;
            }

            .info-total-qr {
                position: relative;
                width: 100%;
            }

            .tbl-total {
                width: 100%;
                border: 2px solid #229954;
            }

            .qr-img {
                margin-top: 15px;
            }

            .text-cuerpo{
                font-size: 12px
            }

            .tbl-qr {
                width: 100%;
            }
            .tbl-tallas {
                width: 100%;
                border-collapse: collapse;
            }

            .tbl-tallas th,
            .tbl-tallas td {
                border: 1px solid #52BE80;
                padding: 5px 3px;
                vertical-align: middle;
            }

            .tbl-tallas th {
                background-color: #D5F5E3;
                text-align: center;
            }

            .tbl-tallas .col-talla {
                text-align: center;
                width: 4%;
            }

            .tbl-tallas .izq { text-align: left; }
            .tbl-tallas .num,
            .tbl-resumen .num { text-align: right; }

            .tbl-tallas .fila-total td,
            .tbl-resumen .fila-total td {
                font-weight: bold;
                background-color: #D5F5E3;
            }

            .tbl-resumen {
                width: 35%;
                float: right;
                margin-top: 8px;
                font-size: 12px;
                border-collapse: collapse;
            }

            .tbl-resumen td {
                border: 1px solid #52BE80;
                padding: 4px 6px;
            }

            .tbl-resumen .etq { text-align: left; }
            /*---------------------------------------------*/

            .m-0{
                margin:0;
            }

            .text-uppercase {
                text-transform: uppercase;
            }

            .p-0{
                padding:0;
            }
        </style>
    </head>

    <body>
        <div class="cabecera">
            <div class="logo">
                <div class="logo-img">
                    <img src="{{ storage_path('app/public/' . preg_replace('#^public/#', '', $empresa->ruta_logo)) }}" class="img-fluid">
                </div>
            </div>
            <div class="empresa">
                <div class="empresa-info">
                    <p class="m-0 p-0 text-uppercase nombre-empresa">{{ DB::table('empresas')->count() == 0 ? 'SISCOM ' : DB::table('empresas')->first()->razon_social }}</p>
                    <p class="m-0 p-0 text-uppercase direccion-empresa">{{ DB::table('empresas')->count() == 0 ? '- ' : DB::table('empresas')->first()->direccion_fiscal }}</p>

                    <p class="m-0 p-0 text-info-empresa">Central telefónica: {{ DB::table('empresas')->count() == 0 ? '-' : DB::table('empresas')->first()->telefono }}</p>
                    <p class="m-0 p-0 text-info-empresa">Email: {{ DB::table('empresas')->count() == 0 ? '-' : DB::table('empresas')->first()->correo }}</p>
                </div>
            </div>
            <div class="comprobante">
                <div class="comprobante-info">
                    <div class="numero-cotizacion">
                        <p class="m-0 p-0 text-uppercase ruc-empresa">RUC {{ DB::table('empresas')->count() == 0 ? '- ' : DB::table('empresas')->first()->ruc }}</p>
                        <div class="nombre-cotizacion">
                            <p class="m-0 p-0 text-uppercase">PEDIDO</p>
                        </div>
                        <p class="m-0 p-0 text-uppercase">{{ 'PE-'.$pedido->id}}</p>
                    </div>
                </div>
            </div>
        </div><br>
        @if ($empresa->condicion == 1)
        <div class="logos-empresas">
            <div class="logo-empresa">
                <img src="{{ public_path() . '/img/cifarelli_1.jpg' }}" class="img-logo">
            </div>
            <div class="logo-empresa">
                <img src="{{ public_path() . '/img/motor.png' }}" class="img-logo">
            </div>
            <div class="logo-empresa">
                <img src="{{ public_path() . '/img/motosierra.jpg' }}" class="img-logo">
            </div>
            <div class="logo-empresa">
                <img src="{{ public_path() . '/img/mochila.jpg' }}" class="img-logo">
            </div>
            <div class="logo-empresa">
                <img src="{{ public_path() . '/img/mochila_jacto.jpg' }}" class="img-logo">
            </div>
            <div class="logo-empresa">
                <img src="{{ public_path() . '/img/filtro.jpg' }}" class="img-logo">
            </div>
            <div class="logo-empresa">
                <img src="{{ public_path() . '/img/llaves.jpg' }}" class="img-logo">
            </div>
        </div><br>
        @endif
        <div class="informacion">
            <table class="tbl-informacion">
                <tbody style="padding-top: 5px; padding-bottom: 5px;">
                    <tr>
                        <td style="padding-left: 5px;">FECHA DE DOCUMENTO</td>
                        <td>:</td>
                        <td>{{ getFechaFormato( $pedido->fecha_registro ,'d/m/Y')}}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 5px;">FECHA DE ATENCION</td>
                        <td>:</td>
                        <td>{{ getFechaFormato( $pedido->fecha_registro ,'d/m/Y')}}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 5px;">FECHA PROPUESTA</td>
                        <td>:</td>
                        <td>{{ getFechaFormato( $pedido->fecha_propuesta ,'d/m/Y')}}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 5px;">CLIENTE</td>
                        <td>:</td>
                        <td>{{ $pedido->cliente_nombre }}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 5px;" class="text-uppercase">{{ $pedido->cliente->tipo_documento }}</td>
                        <td>:</td>
                        <td>{{ $pedido->cliente->documento }}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 5px;">DIRECCIÓN</td>
                        <td>:</td>
                        <td>{{ $pedido->cliente->direccion }}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 5px;">CORREO</td>
                        <td>:</td>
                        <td class="text-uppercase">{{ $pedido->cliente->correo_electronico }}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 5px;">TELEFONO</td>
                        <td>:</td>
                        <td class="text-uppercase">{{ $pedido->cliente->telefono_movil }}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 5px;">ATENDIDO POR</td>
                        <td>:</td>
                        <td>{{ $vendedor_nombre }}</td>
                    </tr>
                </tbody>
            </table>
        </div><br>
        @php
            // Cantidad por producto/color y talla: [indice_fila][talla_id] => cantidad
            $nTallas         = count($tallas);
            $fuente          = $nTallas > 12 ? 8 : ($nTallas > 8 ? 9 : 11);
            $totalesTalla    = [];
            $totalPares      = 0;
            $subtotalItems   = 0;
            foreach ($tallas as $t) { $totalesTalla[$t->id] = 0; }
        @endphp
        <div class="cuerpo">
            <table class="tbl-tallas text-uppercase" cellspacing="0" style="font-size: {{ $fuente }}px;">
                <thead>
                    <tr>
                        <th style="width: 26%;">PRODUCTO / MODELO</th>
                        <th style="width: 11%;">COLOR</th>
                        @foreach ($tallas as $t)
                            <th class="col-talla">{{ $t->descripcion }}</th>
                        @endforeach
                        <th style="width: 6%;">PARES</th>
                        <th style="width: 8%;">PRECIO</th>
                        <th style="width: 10%;">IMPORTE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detalles as $item)
                        @php
                            $porTalla = [];
                            foreach ($item['tallas'] as $it) {
                                $porTalla[$it['talla_id']] = ($porTalla[$it['talla_id']] ?? 0) + (int) $it['cantidad'];
                                $totalesTalla[$it['talla_id']] = ($totalesTalla[$it['talla_id']] ?? 0) + (int) $it['cantidad'];
                            }
                            $totalPares    += (int) $item['cantidad_total'];
                            $subtotalItems += $item['subtotal'];
                        @endphp
                        <tr>
                            <td class="izq">{{ $item['modelo_nombre'].' - '.$item['producto_nombre'] }}</td>
                            <td class="izq">{{ $item['color_nombre'] }}</td>
                            @foreach ($tallas as $t)
                                <td class="col-talla">{{ !empty($porTalla[$t->id]) ? $porTalla[$t->id] : '' }}</td>
                            @endforeach
                            <td class="num"><b>{{ (int) $item['cantidad_total'] }}</b></td>
                            <td class="num">{{ number_format($item['precio_unitario_nuevo'], 2) }}</td>
                            <td class="num">{{ number_format($item['subtotal'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fila-total">
                        <td colspan="2" class="num">TOTAL PARES</td>
                        @foreach ($tallas as $t)
                            <td class="col-talla">{{ $totalesTalla[$t->id] ?: '' }}</td>
                        @endforeach
                        <td class="num">{{ $totalPares }}</td>
                        <td></td>
                        <td class="num">{{ number_format($subtotalItems, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            <table class="tbl-resumen text-uppercase" cellspacing="0">
                <tr>
                    <td class="etq">SUBTOTAL</td>
                    <td class="num">{{ number_format($subtotalItems, 2) }}</td>
                </tr>
                @if ($pedido->monto_embalaje != 0)
                    <tr>
                        <td class="etq">EMBALAJE</td>
                        <td class="num">{{ number_format($pedido->monto_embalaje, 2) }}</td>
                    </tr>
                @endif
                @if ($pedido->monto_envio != 0)
                    <tr>
                        <td class="etq">ENVÍO</td>
                        <td class="num">{{ number_format($pedido->monto_envio, 2) }}</td>
                    </tr>
                @endif
                @if ($pedido->monto_descuento != 0)
                    <tr>
                        <td class="etq">DESCUENTO</td>
                        <td class="num">-{{ number_format($pedido->monto_descuento, 2) }}</td>
                    </tr>
                @endif
                <tr class="fila-total">
                    <td class="etq">TOTAL S/.</td>
                    <td class="num">{{ number_format($pedido->total_pagar, 2) }}</td>
                </tr>
            </table>
            <div style="clear: both;"></div>
        </div><br>
        <div class="info-total-qr">
            <table class="tbl-qr">
                <tr>
                    <td style="width: 60%">
                        <table class="tbl-qr">
                            <tr>
                                <td>
                                    @foreach($empresa->bancos as $banco)
                                        <p class="m-0 p-0 text-cuerpo"><b class="text-uppercase">{{ $banco->descripcion}}</b> {{ $banco->tipo_moneda}} <b>N°: </b> {{ $banco->num_cuenta}} <b>CCI:</b> {{ $banco->cci}}</p>
                                    @endforeach
                                </td>
                            </tr>
                        </table>
                    </td>
                    {{-- <td style="width: 40%;">
                        <table class="tbl-total text-uppercase">
                            <tr>
                                <td style="text-align:left; padding: 5px;"><p class="p-0 m-0">SUBTOTAL: S/.</p></td>
                                <td style="text-align:right; padding: 5px;"><p class="p-0 m-0">{{ number_format($cotizacion->sub_total, 2) }}</p></td>
                            </tr>
                            <tr>
                                <td style="text-align:left; padding: 5px;"><p class="p-0 m-0">IGV: S/.</p></td>
                                <td style="text-align:right; padding: 5px;"><p class="p-0 m-0">{{ number_format($cotizacion->total_igv, 2) }}</p></td>
                            </tr>
                            <tr>
                                <td style="text-align:left; padding: 5px;"><p class="p-0 m-0">TOTAL: S/.</p></td>
                                <td style="text-align:right; padding: 5px;"><p class="p-0 m-0">{{ number_format($cotizacion->total, 2) }}</p></td>
                            </tr>
                        </table>
                    </td> --}}
                </tr>
            </table>
        </div>
    </body>
</html>
