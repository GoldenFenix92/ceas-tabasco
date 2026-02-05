<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Correspondencia {{ $correspondencia->folio }}</title>
    <style>
        @page {
            size: letter landscape;
            margin: 0.5cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 8pt;
            line-height: 1.3;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
        }

        .half {
            width: 47%;
            float: left;
            padding: 0 0.3cm;
        }

        .half:first-child {
            margin-right: 2%;
            border-right: 1px dashed #999;
        }


        .half:last-child {
            padding-left: 0.3cm;
        }

        /* ENCABEZADO */
        .header-logos {
            width: 100%;
            margin-bottom: 5px;
        }

        .header-logos table {
            width: 100%;
            border: none;
        }

        .header-logos td {
            border: none;
            vertical-align: top;
            padding: 0;
        }

        .logo {
            width: 60px;
            height: auto;
        }

        .header-text {
            text-align: center;
            font-size: 7pt;
            font-weight: bold;
            line-height: 1.2;
        }

        .title {
            text-align: center;
            font-size: 8pt;
            font-weight: bold;
            margin: 5px 0;
        }

        /* CAMPOS */
        .field-row {
            margin: 20px 0;
            font-size: 7pt;
        }

        .field-label {
            font-weight: bold;
            display: inline-block;
        }

        .field-line {
            border-bottom: 1px solid #000;
            display: inline-block;
            font-size: 10pt;
            /* Tamaño de letra modificado */
        }

        /* TABLA */
        table.turnados {
            width: 99%;
            border-collapse: collapse;
            margin: 8px 0 5px 0;
            font-size: 7pt;
        }

        table.turnados th {
            background-color: #9D2449;
            color: white;
            border: 1px solid #000;
            padding: 5px 2px;
            text-align: center;
            font-weight: bold;
        }

        table.turnados td {
            border: 1px solid #000;
            padding: 10px 2px;
            text-align: center;
        }

        table.turnados td:first-child {
            text-align: left;
            padding-left: 3px;
            font-size: 5pt;
        }

        .checkbox {
            display: inline-block;
            width: 8px;
            height: 8px;
            border: 1px solid #000;
            background: white;
        }

        .checkbox.checked::before {
            content: 'X';
            font-size: 7pt;
            font-weight: bold;
            position: relative;
            top: -2px;
            left: 1px;
        }

        /* COMENTARIO */
        .comentario {
            margin: 8px 0 5px 0;
        }

        .comentario-label {
            font-weight: bold;
            font-size: 7pt;
            margin-bottom: 2px;
        }

        .comentario-line {
            border-bottom: 1px solid #000;
            height: 12px;
            margin: 2px 0;
        }

        /* FIRMA */
        .firma {
            margin-top: 10px;
            text-align: left;
        }

        .firma-label {
            font-weight: bold;
            font-size: 7pt;
        }

        .firma-line {
            border-bottom: 1px solid #000;
            width: 120px;
            margin-top: 2px;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>
    <div class="container">
        @for($i = 0; $i < 2; $i++)
            <div class="half">
                <!-- LOGOS Y ENCABEZADO -->
                <div class="header-logos">
                    <table>
                        <tr>
                            <td style="width: 18%; text-align: left;">
                                <img src="{{ public_path('images/logo-light.png') }}" class="logo">
                            </td>
                            <td style="width: 64%; text-align: center;">
                                <div class="header-text">
                                    GOBIERNO DEL ESTADO DE TABASCO<br>
                                    COMISIÓN ESTATAL DE AGUA Y SANEAMIENTO<br>
                                    DIRECCIÓN DE OPERACIÓN, MANTENIMIENTO<br>
                                    Y CONTROL DE CALIDAD DEL AGUA
                                </div>
                            </td>
                            <td style="width: 18%; text-align: right;">
                                <img src="{{ public_path('images/logo-ceas.png') }}" class="logo">
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="title">CONTROL DE CORRESPONDENCIA RECEPCIONADA {{ now()->year }}</div>

                <!-- PRIMERA LÍNEA: FECHA, TIPO, FOLIO -->
                <table style="width: 99%; border: none; margin: 15px 0;">
                    <tr>
                        <td style="border: none; width: 33%; padding: 0; text-align: left;">
                            <span class="field-label">FECHA:</span>
                            <span class="field-line" style="width: calc(100% - 50px); display: inline-block;"></span>
                        </td>
                        <td style="border: none; width: 33%; padding: 0; text-align: left;">
                            <span class="field-label">TIPO:</span>
                            <span class="field-line" style="width: calc(100% - 40px); display: inline-block;"></span>
                        </td>
                        <td style="border: none; width: 34%; padding: 0; text-align: left;">
                            <span class="field-label">FOLIO:</span>
                            <span class="field-line" style="width: calc(100% - 50px); display: inline-block;"></span>
                        </td>
                    </tr>
                </table>

                <!-- DE -->
                <div class="field-row">
                    <span class="field-label">DE:</span>
                    <span class="field-line" style="width: calc(99% - 25px); display: inline-block;">
                        {{ $correspondencia->remitente ? $correspondencia->remitente->nombre : '' }}
                    </span>
                </div>

                <!-- PARA -->
                <div class="field-row">
                    <span class="field-label">PARA:</span>
                    <span class="field-line" style="width: calc(99% - 40px); display: inline-block;">
                        {{ $correspondencia->destinatario ? $correspondencia->destinatario->nombre : '' }}
                    </span>
                </div>

                <!-- ASUNTO -->
                <div class="field-row">
                    <span class="field-label" style="width: 48px;">ASUNTO:</span>
                    <span class="field-line" style="width: calc(99% - 48px); display: inline-block;"></span>
                    <span class="field-line"
                        style="width: calc(99% - 48px); display: inline-block; margin-left: 48px; margin-top: 25px;"></span>
                </div>


                <!-- TABLA DE TURNADOS -->
                <table class="turnados">
                    <thead>
                        <tr>
                            <th style="width: 52%;">TURNADO A:</th>
                            <th style="width: 12%;">ATENDER</th>
                            <th style="width: 12%;">COMENTAR</th>
                            <th style="width: 12%;">CONOCIMIENTO</th>
                            <th style="width: 12%;">ARCHIVAR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($turnadosDisponibles as $turnado)
                            @php
                                $marcado = $turnadosMarcados->get($turnado);
                            @endphp
                            <tr>
                                <td>{{ $turnado }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- COMENTARIO -->
                <div class="comentario">
                    <div class="comentario-label">COMENTARIO:</div>
                    <div class="comentario-line">{{ $correspondencia->comentario }}</div>
                    <div class="comentario-line"></div>
                    <div class="comentario-line"></div>
                </div>

                <!-- FIRMA CENTRADA -->
                <div style="text-align: center; margin-top: 28px;">
                    <div style="font-weight: bold; font-size: 7pt; margin-bottom: 5px;">FIRMA:</div>
                    <div style="border-bottom: 1px solid #000; width: 200px; margin: 0 auto; height: 30px;"></div>
                </div>

            </div>
        @endfor

        <div class="clear"></div>
    </div>
</body>

</html>