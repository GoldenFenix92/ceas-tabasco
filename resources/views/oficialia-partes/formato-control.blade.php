<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Control de Correspondencia - Oficialía de Partes</title>
    <style>
        @page {
            size: letter landscape;
            margin: 0.5cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 6pt;
            line-height: 1.2;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .page {
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        .header-table {
            width: 100%;
            margin-bottom: 5px;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .header-text {
            text-align: center;
            font-weight: bold;
            line-height: 1.3;
        }

        .header-title {
            font-size: 8pt;
            font-weight: bold;
            margin: 2px 0;
        }

        .header-subtitle {
            font-size: 7pt;
            font-weight: bold;
            margin: 1px 0;
        }

        table.control {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        table.control th {
            background-color: #9D2449;
            color: white;
            border: 1px solid #000;
            padding: 3px 2px;
            text-align: center;
            font-weight: bold;
            font-size: 5.5pt;
            vertical-align: middle;
        }

        table.control td {
            border: 1px solid #000;
            padding: 8px 2px;
            text-align: center;
            font-size: 6pt;
            height: 25px;
        }

        table.control td:first-child {
            font-weight: bold;
            width: 3%;
        }

        /* Anchos de columnas */
        .col-folio {
            width: 3%;
        }

        .col-fecha-doc {
            width: 5%;
        }

        .col-num-doc {
            width: 5%;
        }

        .col-tipo-doc {
            width: 6%;
        }

        .col-dia-recibido {
            width: 5%;
        }

        .col-enviado-por {
            width: 12%;
        }

        .col-cargo {
            width: 10%;
        }

        .col-dirigido {
            width: 10%;
        }

        .col-asunto {
            width: 15%;
        }

        .col-turnado {
            width: 12%;
        }

        .col-fecha-turnado {
            width: 5%;
        }

        .col-comentarios {
            width: 12%;
        }
    </style>
</head>

<body>
    @foreach($paginas as $foliosPagina)
        <div class="page">
            <table class="header-table">
                <tr>
                    <td style="width: 60%; text-align: left;">
                        <!-- Tira de logos completa alineada a la izquierda -->
                        <img src="{{ public_path('images/logo-obras-publicas.png') }}"
                            style="max-height: 55px; width: auto;">
                    </td>
                    <td style="width: 40%; text-align: right;">
                        <div class="header-text">
                            <div class="header-title">COMISIÓN ESTATAL DE AGUA Y SANEAMIENTO</div>
                            <div class="header-subtitle">DIRECCIÓN DE OPERACIÓN, MANTENIMIENTO Y CONTROL DE CALIDAD DEL AGUA
                            </div>
                            <div class="header-subtitle">CONTROL DE CORRESPONDENCIA {{ now()->year }}</div>
                            <div class="header-subtitle">OFICIALÍA DE PARTES</div>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="control">
                <thead>
                    <tr>
                        <th class="col-folio">N° de<br>Folio</th>
                        <th class="col-fecha-doc">Fecha<br>Documento</th>
                        <th class="col-num-doc">N° de<br>documento</th>
                        <th class="col-tipo-doc">Tipo de<br>Documento</th>
                        <th class="col-dia-recibido">Día de<br>Recibido</th>
                        <th class="col-enviado-por">Enviado por:</th>
                        <th class="col-cargo">Cargo o<br>Dpto.</th>
                        <th class="col-dirigido">Dirigido a:</th>
                        <th class="col-asunto">Asunto</th>
                        <th class="col-turnado">Turnado a:</th>
                        <th class="col-fecha-turnado">Fecha de<br>Turnado</th>
                        <th class="col-comentarios">Comentarios</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($foliosPagina as $folio)
                        <tr>
                            <td>{{ $folio }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</body>

</html>