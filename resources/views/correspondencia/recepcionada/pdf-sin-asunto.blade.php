<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Correspondencia {{ $correspondencia->folio }}</title>
    <style>
        @page {
            size: letter landscape;
            margin: 0.35cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 6.5pt;
            line-height: 1.15;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
        }

        .half {
            width: 48%;
            float: left;
            padding: 0 0.15cm;
        }

        .half:first-child {
            margin-right: 2%;
            border-right: 1px dashed #999;
        }

        .half:last-child {
            padding-left: 0.15cm;
        }

        .header-logos {
            width: 100%;
            margin-bottom: 2px;
        }

        .header-logos table {
            width: 100%;
            border: none;
        }

        .header-logos td {
            border: none;
            vertical-align: middle;
            padding: 0;
        }

        .logo {
            width: 45px;
            height: auto;
        }

        .header-text {
            text-align: center;
            font-size: 5.5pt;
            font-weight: bold;
            line-height: 1.1;
        }

        .title {
            text-align: center;
            font-size: 6.5pt;
            font-weight: bold;
            margin: 2px 0;
        }

        .field-row {
            margin: 3px 0;
            font-size: 6.5pt;
        }

        .field-label {
            font-weight: bold;
        }

        .field-line {
            border-bottom: 1px solid #000;
            display: inline-block;
            font-size: 8pt;
        }

        .asunto-contenido {
            text-align: center;
            font-size: 8pt;
            font-weight: bold;
            margin: 3px 0 4px 0;
            padding: 2px 0;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }

        table.turnados {
            width: 100%;
            border-collapse: collapse;
            margin: 2px 0 2px 0;
            font-size: 5.5pt;
        }

        table.turnados th {
            background-color: #9D2449;
            color: white;
            border: 1px solid #000;
            padding: 2px 1px;
            text-align: center;
            font-weight: bold;
            font-size: 5.5pt;
        }

        table.turnados td {
            border: 1px solid #000;
            padding: 2px 1px;
            text-align: center;
        }

        table.turnados td:first-child {
            text-align: left;
            padding-left: 2px;
            font-size: 5pt;
        }

        .comentario {
            margin: 2px 0;
        }

        .comentario-label {
            font-weight: bold;
            font-size: 6pt;
        }

        .comentario-line {
            border-bottom: 1px solid #000;
            height: 8px;
            margin: 1px 0;
        }

        .firma-area {
            text-align: center;
            margin-top: 3px;
        }

        .firma-label {
            font-weight: bold;
            font-size: 6pt;
        }

        .firma-line {
            border-bottom: 1px solid #000;
            width: 160px;
            margin: 0 auto;
            height: 18px;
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

                <table style="width: 100%; border: none; margin: 4px 0;">
                    <tr>
                        <td style="border: none; width: 50%; padding: 0; text-align: left;">
                            <span class="field-label">FECHA:</span>
                            <span style="border-bottom: 1px solid #000; display: inline-block; width: calc(100% - 45px);">
                                {{ $correspondencia->fecha->format('d/m/Y') }}
                            </span>
                        </td>
                        <td style="border: none; width: 50%; padding: 0; text-align: left;">
                            <span class="field-label">TIPO:</span>
                            <span style="border-bottom: 1px solid #000; display: inline-block; width: calc(100% - 35px);">
                                {{ $correspondencia->tipo ?? '' }}
                            </span>
                        </td>
                    </tr>
                </table>

                <div class="field-row">
                    <span class="field-label">DE:</span>
                    <span style="border-bottom: 1px solid #000; display: inline-block; width: calc(100% - 22px);">
                        {{ $correspondencia->remitente ? $correspondencia->remitente->nombre : '' }}
                    </span>
                </div>

                <div class="field-row">
                    <span class="field-label">PARA:</span>
                    <span style="border-bottom: 1px solid #000; display: inline-block; width: calc(100% - 35px);">
                        {{ $correspondencia->destinatario ? $correspondencia->destinatario->nombre : '' }}
                    </span>
                </div>

                @if($correspondencia->asunto_completo)
                    <div class="asunto-contenido">{{ $correspondencia->asunto_completo }}</div>
                @else
                    <div class="field-row">
                        <span class="field-label">ASUNTO:</span>
                        <span class="field-line" style="width: calc(100% - 55px);"></span>
                    </div>
                    <div class="field-row" style="margin-top: 2px;">
                        <span class="field-line" style="width: 100%;"></span>
                    </div>
                @endif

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

                <div class="comentario">
                    <div class="comentario-label">COMENTARIO:</div>
                    <div class="comentario-line">{{ $correspondencia->comentario }}</div>
                    <div class="comentario-line"></div>
                </div>

                <div class="firma-area">
                    <div class="firma-label">FIRMA:</div>
                    <div class="firma-line"></div>
                </div>
            </div>
        @endfor

        <div class="clear"></div>
    </div>
</body>

</html>