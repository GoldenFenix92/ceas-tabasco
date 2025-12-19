border-collapse: collapse;
margin-bottom: 3px;
/* Menos espacio entre tablas */
table-layout: fixed;
}

th,
td {
border: 1px solid #000;
padding: 2px;
< !DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>Solicitud de Combustible -
            {{ $solicitud->folio }}
        </title>
        <style>
            /* IMPORTAR FUENTE MONTSERRAT DESDE GOOGLE FONTS */
            @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap');

            /* CONFIGURACIÓN DE PÁGINA Y MÁRGENES (CRUCIAL) */
            @page {
                margin: 0.5cm;
                /* Márgenes reducidos a 0.5cm */
                font-family: 'Montserrat', sans-serif;
            }

            body {
                margin: 0;
                padding: 0;
                font-family: 'Montserrat', sans-serif;
                font-size: 10px;
                line-height: 1.1;
                /* Interlineado más ajustado */
            }

            /* ESTILOS DE TABLA */
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 3px;
                /* Menos espacio entre tablas */
                table-layout: fixed;
            }

            th,
            td {
                border: 1px solid #000;
                padding: 2px;
                /* Padding reducido para ajustar al texto */
                vertical-align: middle;
                text-align: center;
                word-wrap: break-word;
            }

            /* CLASES UTILITARIAS */
            .no-border {
                border: none !important;
            }

            .text-left {
                text-align: left;
                padding-left: 5px;
            }

            .text-right {
                text-align: right;
                padding-right: 5px;
            }

            .bold {
                font-weight: bold;
            }

            /* Gris más visible para encabezados */
            .bg-gray {
                background-color: #E0E0E0;
            }

            /* ESTILO ESPECÍFICO DEL ENCABEZADO "CEAS" (Rojo Institucional) */
            .header-bar {
                background-color: #9D2449;
                /* Rojo tipo CEAS/Gobierno */
                color: white;
                font-weight: bold;
                font-size: 11px;
                padding: 3px;
            }

            /* ENCABEZADO CON LOGOS */
            .header-table td {
                border: none;
                vertical-align: middle;
                padding: 0;
            }

            .logo-box {
                width: 20%;
                text-align: center;
            }

            .title-box {
                width: 60%;
                text-align: center;
                font-weight: bold;
                font-size: 11px;
            }

            /* FIRMAS */
            .signature-table {
                margin-top: 20px;
            }

            .signature-table td {
                border: none;
                vertical-align: top;
                padding: 0 5px;
            }

            .signature-line {
                border-top: 1px solid #000;
                margin-top: 5px;
                padding-top: 5px;
                width: 90%;
                margin-left: auto;
                margin-right: auto;
            }

            /* AJUSTE PARA FILAS DE ALTURA MINIMA */
            .h-30 {
                height: 15px;
            }

            /* CONTENEDOR PRINCIPAL PARA CENTRADO */
            .main-container {
                width: 100%;
                margin: 0 auto;
                text-align: center;
            }
        </style>
    </head>

    <body>
        <div class="main-container">
            <table class="header-table">
                <tr>
                    <td class="logo-box">
                        <img src="{{ public_path('images/logo-light.png') }}" style="width: 100px;" alt="Tabasco">
                    </td>
                    <td class="title-box">
                        GOBIERNO DEL ESTADO DE TABASCO<br>
                        COMISIÓN ESTATAL DE AGUA Y SANEAMIENTO<br>
                        DIRECCIÓN DE OPERACIÓN, MANTENIMIENTO Y CONTROL DE CALIDAD DEL AGUA<br>
                        DEPARTAMENTO DE ENLACE ADMINISTRATIVO<br><br>
                        <span style="font-size: 14px;">SOLICITUD DE COMBUSTIBLE</span>
                    </td>
                    <td class="logo-box">
                        <img src="{{ public_path('images/logo-ceas.png') }}" style="width: 100px;" alt="CEAS">
                    </td>
                </tr>
            </table>

            <div style="height: 5px;"></div>

            <table>
                <tr class="bg-gray bold">
                    <td style="width: 70%;">AREA SOLICITANTE</td>
                    <td style="width: 15%;">FECHA</td>
                    <td style="width: 15%;">IMPORTE SOLICITADO</td>
                </tr>
                <tr>
                    <td>{{ strtoupper($solicitud->areaSolicitante->nombre ?? 'N/A') }}</td>
                    <td>{{ \Carbon\Carbon::parse($solicitud->fecha)->format('d/m/Y') }}</td>
                    <td>${{ number_format($solicitud->monto, 2) }}</td>
                </tr>
            </table>

            <table>
                <tr class="bg-gray bold">
                    <td>No. INVENTARIO</td>
                    <td>PLACA</td>
                    <td>MARCA</td>
                    <td>MODELO</td>
                    <td>SERIE</td>
                </tr>
                <tr>
                    <td>{{ $solicitud->unidad->inventario ?? 'N/A' }}</td>
                    <td>{{ $solicitud->unidad->placa ?? 'N/A' }}</td>
                    <td>{{ $solicitud->unidad->marca ?? 'N/A' }}</td>
                    <td>{{ $solicitud->unidad->modelo ?? 'N/A' }}</td>
                    <td>{{ $solicitud->unidad->serie ?? 'N/A' }}</td>
                </tr>
            </table>

            <table>
                <tr class="bg-gray bold">
                    <td style="width: 40%;">DISTANCIA EN KILOMETROS POR RECORRER</td>
                    <td style="width: 30%;">KILOMETRAJE INICIAL</td>
                    <td style="width: 30%;">KILOMETRAJE FINAL</td>
                </tr>
                <tr>
                    <td>{{ $solicitud->distancia_km ? number_format($solicitud->distancia_km, 2) . ' Km' : '' }}</td>
                    <td>{{ $solicitud->kilometraje_inicial ? number_format($solicitud->kilometraje_inicial, 2) . ' Km' : '' }}
                    </td>
                    <td>{{ $solicitud->kilometraje_final ? number_format($solicitud->kilometraje_final, 2) . ' Km' : '' }}
                    </td>
                </tr>
            </table>

            <table>
                @if($solicitud->actividades->count() > 0)
                    @foreach($solicitud->actividades as $actividad)
                        <tr>
                            <td class="bold h-30 text-left" style="padding-left: 10px;">{{ $loop->iteration }}.
                                {{ strtoupper($actividad->descripcion) }}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="bold h-30">&nbsp;</td>
                    </tr>
                @endif
            </table>

            <table>
                <tr>
                    <td colspan="4" class="header-bar">
                        DATOS EXCLUSIVOS PARA SER LLENADO POR EL DEPARTAMENTO DE ENLACE ADMINISTRATIVO.
                    </td>
                </tr>
                <tr class="bg-gray bold">
                    <td style="width: 30%;">IMPORTE AUTORIZADO</td>
                    <td style="width: 70%;" colspan="3">CANTIDAD CON LETRA</td>
                </tr>
                <tr>
                    <td class="h-30"></td>
                    <td colspan="3"></td>
                </tr>
                <tr class="bg-gray bold">
                    <td rowspan="2" style="vertical-align: middle;">No. FACTURA</td>
                    <td colspan="3">VALES DE COMBUSTIBLE</td>
                </tr>
                <tr class="bg-gray bold">
                    <td>DEL</td>
                    <td colspan="2">AL</td>
                </tr>
                <tr>
                    <td class="h-30"></td>
                    <td></td>
                    <td colspan="2"></td>
                </tr>
            </table>

            <table class="signature-table">
                <tr class="bold">
                    <td width="33%">SOLICITA</td>
                    <td width="33%">AUTORIZA</td>
                    <td width="33%">RECIBE</td>
                </tr>
                <tr>
                    <td style="height: 35px;"></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>
                        <div class="signature-line">
                            <span class="bold">{{ strtoupper($solicita->nombre_completo ?? 'N/A') }}</span><br>
                            <span
                                style="font-weight: normal; font-size: 9px;">{{ strtoupper($solicita->cargo ?? '') }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="signature-line">
                            <span
                                class="bold">{{ strtoupper($solicitud->autoriza->nombre_completo ?? 'N/A') }}</span><br>
                            <span
                                style="font-weight: normal; font-size: 9px;">{{ strtoupper($solicitud->autoriza->cargo ?? '') }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="signature-line">
                            <span class="bold">{{ strtoupper($recibe->nombre_completo ?? 'N/A') }}</span><br>
                            <span
                                style="font-weight: normal; font-size: 9px;">{{ strtoupper($recibe->cargo ?? '') }}</span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </body>

    </html>