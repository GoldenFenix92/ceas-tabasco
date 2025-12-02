<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte - {{ $tableName }}</title>
    <style>
        /* IMPORTAR FUENTE MONTSERRAT DESDE GOOGLE FONTS */
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap');

        /* CONFIGURACIÓN DE PÁGINA Y MÁRGENES (CRUCIAL) */
        @page {
            margin: 0.5cm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Montserrat', sans-serif;
            font-size: 10px;
            line-height: 1.1;
        }

        /* ESTILOS DE TABLA */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
            table-layout: fixed;
        }

        /* CELDAS CON ALTURA AUTOMÁTICA ADAPTABLE */
        th,
        td {
            border: 1px solid #000;
            padding: 3px;
            vertical-align: middle;
            text-align: center;
            word-wrap: break-word;
            overflow: visible;
            height: 2em;
            line-height: 1.0;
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

        /* CONTENEDOR PRINCIPAL */
        .main-container {
            width: 100%;
            margin: 0 auto;
            text-align: center;
        }

        /* Ajuste para tabla de datos */
        .data-table th {
            background-color: #333;
            color: white;
            font-size: 7.5px;
            padding: 3px 2px;
            line-height: 1.3;
        }

        .data-table td {
            font-size: 8px;
            line-height: 1.0;
        }

        /* ========================================== */
        /* 🎯 ANCHOS Y ALINEACIONES POR COLUMNA */
        /* ========================================== */

        /* Primera columna (N°) - 2% CENTRADO */
        .data-table th.col-first,
        .data-table td.col-first {
            width: 2%;
            font-size: 6px;
            padding: 2px 1px;
            text-align: center;
        }

        /* Columna FECHA - 12% IZQUIERDA */
        .data-table th.col-fecha,
        .data-table td.col-fecha {
            width: 8%;
            text-align: left;
        }

        /* Columna ADMINISTRACIÓN MUNICIPAL - 15% IZQUIERDA */
        .data-table th.col-admin,
        .data-table td.col-admin {
            width: 15%;
            text-align: left;
            padding-left: 3px;
        }

        /* Columna LOCALIDAD - 15% IZQUIERDA */
        .data-table th.col-localidad,
        .data-table td.col-localidad {
            width: 15%;
            text-align: left;
            padding-left: 3px;
        }

        /* Columna DESCRIPCIÓN - 40% JUSTIFICADO */
        .data-table th.col-descripcion,
        .data-table td.col-descripcion {
            width: 100%;
            text-align: left;
            padding-left: 3px;
            padding-right: 3px;
        }

        /* Columna SISTEMA - 16% IZQUIERDA */
        .data-table th.col-sistema,
        .data-table td.col-sistema {
            width: 16%;
            text-align: left;
            padding-left: 3px;
        }

        /* TOTAL: 2% + 12% + 15% + 15% + 40% + 16% = 100% ✓ */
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
                    <span style="font-size: 14px;">REPORTE: {{ strtoupper(str_replace('_', ' ', $tableName)) }}</span>
                </td>
                <td class="logo-box">
                    <img src="{{ public_path('images/logo-ceas.png') }}" style="width: 100px;" alt="CEAS">
                </td>
            </tr>
        </table>

        <div style="height: 10px;"></div>

        <table class="data-table">
            <thead>
                <tr>
                    @foreach($columns as $col)
                    @php
                    $class = '';

                    if ($loop->first) {
                    $class = 'col-first';
                    } elseif (stripos($col, 'fecha') !== false) {
                    $class = 'col-fecha';
                    } elseif (stripos($col, 'administracion') !== false || stripos($col, 'municipal') !== false) {
                    $class = 'col-admin';
                    } elseif (stripos($col, 'localidad') !== false) {
                    $class = 'col-localidad';
                    } elseif (stripos($col, 'descripcion') !== false || stripos($col, 'problema') !== false) {
                    $class = 'col-descripcion';
                    } elseif (stripos($col, 'sistema') !== false) {
                    $class = 'col-sistema';
                    }
                    @endphp
                    <th class="{{ $class }}">{{ strtoupper(str_replace('_', ' ', $col)) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($tableData as $row)
                <tr>
                    @foreach($columns as $col)
                    @php
                    $class = '';

                    if ($loop->first) {
                    $class = 'col-first';
                    } elseif (stripos($col, 'fecha') !== false) {
                    $class = 'col-fecha';
                    } elseif (stripos($col, 'administracion') !== false || stripos($col, 'municipal') !== false) {
                    $class = 'col-admin';
                    } elseif (stripos($col, 'localidad') !== false) {
                    $class = 'col-localidad';
                    } elseif (stripos($col, 'descripcion') !== false || stripos($col, 'problema') !== false) {
                    $class = 'col-descripcion';
                    } elseif (stripos($col, 'sistema') !== false) {
                    $class = 'col-sistema';
                    }
                    @endphp
                    <td class="{{ $class }}">{{ $row->$col }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>