<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Factura - {{ $sale['invoice_number'] }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            padding: 10px;
            color: #333;
        }
        
        .invoice-container {
            max-width: 100%;
            background: white;
        }

        /* Reemplazo de flexbox por tablas de estructura */
        .w-100 { width: 100%; }
        .align-top { vertical-align: top; }
        
        .header-table {
            margin-bottom: 15px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .company-data {
            font-size: 10px;
            line-height: 1.3;
        }

        .company-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .invoice-box {
            border: 1px solid #333;
            padding: 10px;
            background: #f9f9f9;
            line-height: 1.5;
        }

        .invoice-box h2 {
            font-size: 14px;
            text-align: center;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .invoice-box p {
            font-size: 10px;
        }

        .customer-table {
            margin-bottom: 15px;
            padding: 8px;
            border: 1px solid #ccc;
        }

        .customer-table td {
            padding: 3px 5px;
            font-size: 11px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .items-table thead th {
            background: #f2f2f2;
            color: #000;
            padding: 6px;
            font-size: 10px;
            text-align: left;
            border: 1px solid #ccc;
        }
        
        .items-table tbody td {
            padding: 6px;
            border: 1px solid #ccc;
            font-size: 11px;
        }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        .totals-container {
            width: 100%;
            margin-bottom: 15px;
        }

        .totals-table {
            width: 320px;
            float: right;
            border-collapse: collapse;
        }
        
        .totals-table td {
            padding: 4px;
            font-size: 11px;
            border: 1px solid #ccc;
        }

        .literal-box {
            font-size: 11px;
            margin-bottom: 20px;
            font-style: italic;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #333;
            line-height: 1.4;
            border-top: 1px dashed #999;
            padding-top: 10px;
        }

        .clear {
            clear: both;
        }
        
        @page {
            margin: 25px;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        
        <table class="w-100 header-table">
            <tr>
                <td class="align-top company-data" style="width: 55%;">
                    <div class="company-title"><strong>{{ $branch['name'] ?? 'HIPERMAXI S.A.' }}</strong></div>
                    <div>{{ $branch['sucursal_name'] ?? 'SUCURSAL N. 9' }}</div>
                    <div>No. Punto de Venta: {{ $branch['punto_venta'] ?? '0' }}</div>
                    <div>{{ $branch['address'] ?? 'AVDA BLANCO GALINDO K 12 NRO 2029' }}</div>
                    <div>{{ $branch['city'] ?? 'COCHABAMBA' }}</div>
                </td>
                <td class="align-top" style="width: 45%;">
                    <div class="invoice-box">
                        <h2>FACTURA</h2>
                        <p class="text-center" style="font-weight: bold; margin-bottom: 5px;">(Con Derecho a Crédito Fiscal)</p>
                        <table class="w-100" style="font-size: 11px;">
                            <tr>
                                <td><strong>NIT:</strong></td>
                                <td class="text-right">{{ $company['nit'] ?? '1028627025' }}</td>
                            </tr>
                            <tr>
                                <td><strong>FACTURA N°:</strong></td>
                                <td class="text-right">{{ $sale['invoice_number'] ?? '487634' }}</td>
                            </tr>
                            <tr>
                                <td class="align-top"><strong>CÓD. AUTORIZACIÓN:</strong></td>
                                <td class="text-right" style="word-break: break-all; font-size: 9px; width: 65%;">
                                    {{ $sale['cuf'] ?? '4661AB1B4333172D2372BF7A339C5734273B73EF431F9F33080CEAF74' }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <table class="w-100 customer-table">
            <tr>
                <td style="width: 15%;"><strong>Fecha:</strong></td>
                <td style="width: 45%;">{{ \Carbon\Carbon::parse($sale['created_at'])->format('d/m/Y h:i A') }}</td>
                <td style="width: 15%;"><strong>NIT/CI/CEX:</strong></td>
                <td style="width: 25%;">{{ $sale['customer']['document_number'] ?? '5904944' }}</td>
            </tr>
            <tr>
                <td><strong>Nombre/Razón Social:</strong></td>
                <td>{{ strtoupper($sale['customer']['full_name'] ?? 'MELGAREJO.') }}</td>
                <td><strong>Cod. Cliente:</strong></td>
                <td>{{ $sale['customer']['id'] ?? '5904944' }}</td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 15%;">CÓDIGO</th>
                    <th style="width: 10%;" class="text-right">CANTIDAD</th>
                    <th style="width: 12%;">UNIDAD MEDIDA</th>
                    <th style="width: 35%;">DESCRIPCIÓN</th>
                    <th style="width: 10%;" class="text-right">P. UNITARIO</th>
                    <th style="width: 8%;" class="text-right">DESCUENTO</th>
                    <th style="width: 10%;" class="text-right">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale['items'] as $item)
                    <tr>
                        <td>{{ $item['product']['barcode'] ?? '777490440756' }}</td>
                        <td class="text-right">{{ number_format($item['quantity'], 5, '.', '') }}</td>
                        <td>{{ $item['product']['unit'] ?? 'Unidad (Bienes)' }}</td>
                        <td>{{ strtoupper($item['product']['name'] ?? 'DETERGENTE EN POLV') }}</td>
                        <td class="text-right">{{ number_format($item['unit_price'], 5, '.', '') }}</td>
                        <td class="text-right">{{ number_format($item['discount'] ?? 0, 5, '.', '') }}</td>
                        <td class="text-right">{{ number_format($item['subtotal'], 5, '.', '') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals-container">
            <table class="totals-table">
                <tr>
                    <td>SUBTOTAL Bs</td>
                    <td class="text-right">{{ number_format($sale['subtotal'], 2, '.', '') }}</td>
                </tr>
                <tr>
                    <td>DESCUENTO Bs</td>
                    <td class="text-right">{{ number_format($sale['discount'] ?? 0, 2, '.', '') }}</td>
                </tr>
                <tr>
                    <td><strong>TOTAL Bs</strong></td>
                    <td class="text-right"><strong>{{ number_format($sale['total'], 2, '.', '') }}</strong></td>
                </tr>
                <tr>
                    <td>MONTO GIFT CARD Bs</td>
                    <td class="text-right">{{ number_format($sale['gift_card'] ?? 0, 2, '.', '') }}</td>
                </tr>
                <tr style="background: #f9f9f9;">
                    <td><strong>MONTO A PAGAR Bs</strong></td>
                    <td class="text-right"><strong>{{ number_format($sale['total'], 2, '.', '') }}</strong></td>
                </tr>
                <tr>
                    <td style="font-size: 10px;">IMPORTE BASE CRÉDITO FISCAL</td>
                    <td class="text-right" style="font-size: 10px;">{{ number_format($sale['total'], 2, '.', '') }}</td>
                </tr>
            </table>
            <div class="clear"></div>
        </div>

        <div class="literal-box">
            <strong>Son:</strong> {{ $sale['literal_amount'] ?? 'Ochenta 40/100 Bolivianos' }}
        </div>

        <div class="footer">
            <p>ESTA FACTURA CONTRIBUYE AL DESARROLLO DEL PAÍS, EL USO ILÍCITO SERÁ SANCIONADO PENALMENTE DE ACUERDO A LEY</p>
            <p style="font-weight: bold; margin: 3px 0;">Ley N° 453: Puedes acceder a la reclamación cuando tus derechos han sido vulnerados.</p>
            <p>Este documento es la Representación Gráfica de un Documento Fiscal Digital emitido fuera de línea, verifique su envío con su proveedor o en la página web www.impuestos.gob.bo</p>
        </div>
        
    </div>
</body>
</html>