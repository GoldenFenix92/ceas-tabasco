<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Oficio {{ $oficio->numero_oficio }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');
        
        @page {
            margin: 2cm;
        }
        
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.3;
            color: #000;
        }
        
        .header-logos {
            text-align: center;
            margin-bottom: 5px;
        }
        
        .header-logos img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .header {
            text-align: right;
            margin-bottom: 10px;
        }
        
        .header-title {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 5px;
            line-height: 1.2;
            display: inline-block;
            text-align: left;
        }
        
        .fecha {
            text-align: right;
            font-size: 12pt;
            margin: 15px 0;
        }
        
        .destinatario {
            margin: 15px 0;
            font-size: 12pt;
        }
        
        .destinatario-nombre {
            font-weight: bold;
        }
        
        .destinatario-cargo {
            margin-top: 2px;
            font-weight: normal;
        }
        
        .presente {
            font-weight: bold;
            margin-top: 5px;
        }
        
        .cuerpo {
            text-align: justify;
            margin: 20px 0;
            font-size: 11pt;
            line-height: 1.3;
        }
        
        .despedida {
            margin: 15px 0;
            font-size: 12pt;
        }
        
        .firma-seccion {
            text-align: center;
            margin-top: 50px;
            font-size: 11pt;
        }
        
        .atentamente {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .cargo-firma {
            margin-top: 5px;
        }
        
        .nombre-firma {
            font-weight: bold;
            margin-top: 40px;
        }
        
        .ccp-seccion {
            margin-top: 15px;
            font-size: 6pt;
            max-height: 55px;
            overflow: hidden;
        }
        
        .ccp-item {
            margin: 0;
            line-height: 1.1;
        }
        
        .firmas-footer {
            margin-top: 25px;
            width: 100%;
        }
        
        .firmas-footer table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .firma-left,
        .firma-right {
            text-align: center;
            vertical-align: top;
            width: 40%;
            font-size: 7pt;
            padding: 0 20px;
        }
        
        .firma-cargo {
            font-size: 6pt;
        }
        
        .firma-spacer {
            width: 40%;
        }
        
        .separador {
            position: absolute;
            bottom: 60px;
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
        }
        
        .separador img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .footer-img {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
        }
        
        .footer-img img {
            width: 100%;
            height: auto;
            display: block;
        }
    </style>
</head>
<body>
    {{-- Logos de encabezado --}}
    @php
        $headerPath = public_path('images/logo-encabezado.png');
    @endphp
    @if(file_exists($headerPath))
        <div class="header-logos">
            <img src="{{ $headerPath }}" alt="Header">
        </div>
    @endif
    
    {{-- Encabezado (alineado a la derecha) --}}
    <div class="header">
        <div class="header-title">
            DIRECCIÓN DE OPERACIÓN, MANTENIMIENTO<br>
            Y CONTROL DE CALIDAD DEL AGUA<br>
            OFICIO No. CEASDOMCCA/ECR/{{ $oficio->numero_oficio }}/2025<br>
            ASUNTO: {{ strtoupper(str_replace('_', ' ', $oficio->tipo_oficio)) }}.
        </div>
    </div>
    
    {{-- Fecha --}}
    <div class="fecha">
        Ra. Coronel Traconis 3ra. Centro, Tabasco; 
        {{ ucfirst(\Carbon\Carbon::parse($oficio->created_at)->locale('es')->isoFormat('D [de] MMMM [de] YYYY')) }}.
    </div>
    
    {{-- Destinatario --}}
    <div class="destinatario">
        <div class="destinatario-nombre">
        <div class="destinatario-nombre">
            {{ strtoupper($dirigido->nombre_completo) }}
        </div>
        <div class="destinatario-cargo">{{ nl2br(e(wordwrap(strtoupper($dirigido->cargo), 40, "\n"))) }}</div>
        <div class="presente">P R E S E N T E.</div>
    </div>
    
    {{-- Cuerpo del oficio --}}
    <div class="cuerpo">
        @if($oficio->tipo_oficio === 'pase_salida')
            Anexo al presente, pase de salida del C. <strong>
            {{ strtoupper($oficio->nombre_completo) }}
            </strong>, del día {{ \Carbon\Carbon::parse($oficio->fecha_pase)->locale('es')->isoFormat('D [de] MMMM') }} del presente año, 
            por {{ $oficio->horas_solicitadas }} horas ({{ $oficio->horas_solicitadas }}/8), personal adscrito a la 
            <strong>{{ strtoupper($oficio->area_adscripcion) }}</strong> de esta Dirección a mi cargo; 
            Lo anterior para los trámites correspondientes.
        @else
            Por este medio comunico a usted, que se le autoriza 
            @if($oficio->es_rango)
                los días del {{ $oficio->dia_solicitado }} al {{ $oficio->dia_fin }}
            @else
                el día {{ $oficio->dia_solicitado }}
            @endif
            de {{ strtolower(\Carbon\Carbon::parse($oficio->created_at)->locale('es')->isoFormat('MMMM')) }} del presente año, 
            a cuenta de vacaciones extraordinarias 2025 ({{ $oficio->dias_totales }}/8) 
            @if($oficio->tipo_oficio === 'dia_extraordinario')
                al C. <strong>
                @php
                    $palabrasSolicitante = explode(' ', $oficio->nombre_completo);
                    $inicialesMayusculasSolicitante = array_map(function($palabra) {
                        return mb_strtoupper(mb_substr($palabra, 0, 1)) . mb_strtolower(mb_substr($palabra, 1));
                    }, $palabrasSolicitante);
                    echo implode(' ', $inicialesMayusculasSolicitante);
                @endphp
                </strong>, personal adscrito al 
                <strong>{{ strtoupper($oficio->area_adscripcion) }}</strong> de esta Dirección a mi cargo; 
            @endif
            Lo anterior para los trámites correspondientes.
        @endif
    </div>
    
    <div class="despedida">
        Sin otro en particular, le envío un cordial saludo.
    </div>
    
    {{-- Firma principal --}}
    <div class="firma-seccion">
        <div class="atentamente">A T E N T A M E N T E</div>
        <div class="cargo-firma">EL DIRECTOR</div>
        <div class="nombre-firma">ING. EFRAÍN CAMPOS RIVERO</div>
    </div>
    
    {{-- C.c.p. --}}
    <div class="ccp-seccion">
        @if($ccps && $ccps->count() > 0)
            @foreach($ccps as $ccp)
                <div class="ccp-item">C.c.p. {{ $ccp->nombre_completo }}.- {{ $ccp->cargo }}</div>
            @endforeach
        @endif
        <div class="ccp-item">C.c.p. Archivo</div>
    </div>
    
    {{-- Firmas de autoriza y elaboró (centradas, sin líneas) --}}
    <div class="firmas-footer">
        <table>
            <tr>
                <td class="firma-left">
                    <strong>Autorizó</strong><br><br><br><br>
                    <strong>{{ $autoriza->nombre_completo }}</strong><br>
                    <span class="firma-cargo">{{ strtolower($autoriza->cargo) }}</span>
                </td>
                <td class="firma-spacer"></td>
                <td class="firma-right">
                    <strong>Elaboró</strong><br><br><br><br>
                    <strong>{{ $elaboro->nombre_completo }}</strong><br>
                    <span class="firma-cargo">{{ strtolower($elaboro->cargo) }}</span>
                </td>
            </tr>
        </table>
    </div>
    
    {{-- Separador --}}
    @php
        $separadorPath = public_path('images/separador-pie-de-pagina.png');
    @endphp
    @if(file_exists($separadorPath))
        <div class="separador">
            <img src="{{ $separadorPath }}" alt="Separador">
        </div>
    @endif
    
    {{-- Footer --}}
    @php
        $footerPath = public_path('images/pie-de-pagina.png');
    @endphp
    @if(file_exists($footerPath))
        <div class="footer-img">
            <img src="{{ $footerPath }}" alt="Footer">
        </div>
    @endif
</html>
    {{-- Segunda página para Pase de Salida --}}
    @if($oficio->tipo_oficio === 'pase_salida')
        <div style="page-break-before: always;"></div>
        
        {{-- Contenedor con márgenes ajustados para simular 1cm (Global es 2cm, así que -1cm expande) --}}
        <div style="margin-left: -1cm; margin-right: -1cm;">
            
            {{-- Header Segunda Página --}}
            <div style="text-align: center; margin-bottom: 10px;">
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 20%; vertical-align: middle; text-align: left;">
                            <img src="{{ public_path('images/logo-light.png') }}" style="width: 110px; height: auto;">
                        </td>
                        <td style="width: 60%; text-align: center; vertical-align: middle;">
                            <div style="font-weight: bold; font-size: 12pt; color: #800000;">GOBIERNO DEL ESTADO DE TABASCO</div>
                            <div style="font-weight: bold; font-size: 9pt;">DIRECCIÓN DE OPERACIÓN, MANTENIMIENTO Y CONTROL DE CALIDAD DEL AGUA</div>
                            <div style="font-weight: bold; font-size: 9pt;">UNIDAD DE ENLACE ADMINISTRATIVO</div>
                            <br>
                            <div style="font-weight: bold; font-size: 13pt;">FORMATO DE PASE DE SALIDA</div>
                        </td>
                        <td style="width: 20%; vertical-align: middle; text-align: right;">
                             <img src="{{ public_path('images/logo-ceas.png') }}" style="width: 130px; height: auto;" onerror="this.style.display='none'">
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Formulario --}}
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 5px; font-size: 9pt;">
                <tr>
                    <td style="width: 25%; font-weight: bold;">NOMBRE DEL TRABAJADOR:</td>
                    <td colspan="3" style="border: 1px solid #000; padding: 2px 5px; text-align: center; font-weight: bold;">
                        {{ strtoupper($oficio->nombre_completo) }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">ÁREA DE ADSCRIPCIÓN:</td>
                    <td colspan="3" style="border: 1px solid #000; padding: 2px 5px; text-align: center; font-weight: bold;">
                        {{ strtoupper($oficio->area_adscripcion) }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">CATEGORÍA:</td>
                    <td colspan="3" style="border: 1px solid #000; padding: 2px 5px; text-align: center; font-weight: bold;">
                        {{ strtoupper($oficio->user->categoria ?? '') }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">FUNCIÓN:</td>
                    <td colspan="3" style="border: 1px solid #000; padding: 2px 5px; text-align: center; font-weight: bold;">
                        {{ strtoupper($oficio->user->funciones ?? '') }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%; font-weight: bold;">FECHA:</td>
                    <td style="width: 25%; border: 1px solid #000; padding: 2px 5px; text-align: center; font-weight: bold;">
                        {{ \Carbon\Carbon::parse($oficio->fecha_pase)->format('d/m/Y') }}
                    </td>
                    <td style="width: 20%; font-weight: bold; text-align: right; padding-right: 10px;">TOTAL DE HORAS:</td>
                    <td style="width: 30%; border: 1px solid #000; padding: 2px 5px; text-align: center; font-weight: bold;">
                        {{ $oficio->horas_solicitadas }} Hrs. ({{ $oficio->horas_solicitadas }}/8)
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">HORA DE SALIDA:</td>
                    <td style="border: 1px solid #000; padding: 2px 5px; text-align: center; font-weight: bold;">
                        {{ $horaSalida ?? '' }}
                    </td>
                    <td style="font-weight: bold; text-align: right; padding-right: 10px;">HORA DE REGRESO:</td>
                    <td style="border: 1px solid #000; padding: 2px 5px; text-align: center; font-weight: bold;">
                        
                    </td>
                </tr>
            </table>

            {{-- Firmas --}}
            <div style="margin-top: 50px;">
                <table style="width: 100%; text-align: center; font-size: 8pt;">
                    <tr>
                        <td style="width: 33%; vertical-align: top; padding: 0 10px;">
                            <div style="font-weight: bold; margin-bottom: 40px;">FIRMA DEL TRABAJADOR</div>
                            <div style="border-top: 1px solid #000; margin-bottom: 5px;"></div>
                            <strong>C. {{ $oficio->nombre_completo }}</strong><br>
                            <span class="firma-cargo">{{ strtolower($elaboro->cargo) }}</span>
                        </td>
                        <td style="width: 33%; vertical-align: top; padding: 0 10px;">
                            <div style="font-weight: bold; margin-bottom: 40px;">JEFE INMEDIATO</div>
                            <div style="border-top: 1px solid #000; margin-bottom: 5px;"></div>
                            <strong>{{ $autoriza->nombre_completo }}</strong><br>
                            {{ $autoriza->cargo }}
                        </td>
                        <td style="width: 33%; vertical-align: top; padding: 0 10px;">
                            <div style="font-weight: bold; margin-bottom: 40px;">Vo. Bo.</div>
                            <div style="border-top: 1px solid #000; margin-bottom: 5px;"></div>
                            <strong>ING. EFRAÍN CAMPOS RIVERO</strong><br>
                            Director de Operación, Mantenimiento y Control de Calidad del Agua
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Footer Legal --}}
            <div style="margin-top: 30px; font-size: 7pt; text-align: justify;">
                FUNDAMENTO LEGAL: DE CONFORMIDAD CON LOS ARTÍCULOS 51 Y 52 DE LAS CONDICIONES GENERALES DEL TRABAJO.
            </div>
        </div>
    @endif
</body>
</html>
