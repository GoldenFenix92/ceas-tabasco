<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Completo de Datos</title>
    <style>
        /* IMPORTAR FUENTE MONTSERRAT DESDE GOOGLE FONTS */
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10px;
            color: #7f8c8d;
        }

        .sheet-title {
            background-color: #2c3e50;
            color: white;
            padding: 8px;
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9px;
            page-break-inside: auto;
        }

        thead {
            background-color: #34495e;
            color: white;
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        th,
        td {
            border: 1px solid #bdc3c7;
            padding: 5px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            font-weight: bold;
            text-transform: uppercase;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .index-col {
            text-align: center;
            font-weight: bold;
            background-color: #ecf0f1;
            width: 30px;
        }

        .empty-cell {
            color: #95a5a6;
            font-style: italic;
            text-align: center;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30px;
            border-top: 1px solid #bdc3c7;
            text-align: center;
            font-size: 8px;
            color: #7f8c8d;
            padding-top: 5px;
            background-color: white;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Reporte Completo de Datos Importados</h1>
        <p>Generado el {{ date('d/m/Y H:i') }} | Total Hojas: {{ count($hojas) }}</p>
    </div>

    @foreach($hojas as $index => $hoja)
        <div class="sheet-section">
            <div class="sheet-title">Hoja {{ $index + 1 }}: {{ $hoja }}</div>

            @php
                $datosHoja = $datosPorHoja[$hoja];
                $firstRow = $datosHoja->first();
                $estructura = $firstRow->estructura_encabezados ?? [];
                $filasEncabezado = $firstRow->filas_encabezado ?? 1;

                $niveles = [];
                if (!empty($estructura)) {
                    foreach ($estructura as $item) {
                        $niveles[$item['nivel']][] = $item;
                    }
                }
            @endphp

            <table>
                <thead>
                    @if($filasEncabezado > 1 && !empty($estructura))
                        @foreach($niveles as $nivel => $items)
                            <tr>
                                @if($nivel == 0)
                                    <th rowspan="{{ $filasEncabezado }}" class="index-col">#</th>
                                @endif
                                @foreach($items as $item)
                                    <th colspan="{{ $item['colspan'] ?? 1 }}" rowspan="{{ $item['rowspan'] ?? 1 }}">
                                        {{ strtoupper($item['texto']) }}
                                    </th>
                                @endforeach
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <th class="index-col">#</th>
                            @if($firstRow && $firstRow->encabezados)
                                @foreach($firstRow->encabezados as $header)
                                    <th>{{ strtoupper(str_replace('_', ' ', $header)) }}</th>
                                @endforeach
                            @endif
                        </tr>
                    @endif
                </thead>
                <tbody>
                    @foreach($datosHoja as $dato)
                        <tr>
                            <td class="index-col">{{ $loop->iteration }}</td>
                            @if($dato->datos)
                                @foreach($dato->datos as $valor)
                                    <td>{{ $valor ?? '---' }}</td>
                                @endforeach
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

    <div class="footer">
        Gobierno del Estado de Tabasco | Reporte Generado Electrónicamente
    </div>
</body>

</html>