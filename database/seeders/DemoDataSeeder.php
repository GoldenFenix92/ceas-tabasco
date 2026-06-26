<?php

namespace Database\Seeders;

use App\Models\ActividadSolicitud;
use App\Models\Asunto;
use App\Models\CorrespondenciaRecepcionada;
use App\Models\CorrespondenciaTurnado;
use App\Models\Destinatario;
use App\Models\Document;
use App\Models\Folder;
use App\Models\Oficio;
use App\Models\Remitente;
use App\Models\SolicitudCombustible;
use App\Models\Turnado;
use App\Models\Unidad;
use App\Models\AreaSolicitante;
use App\Models\Chofer;
use App\Models\Directivo;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', config('app.admin_email'))->first();
        if (!$admin) {
            return;
        }

        $this->correspondencias($admin);
        $this->folders($admin);
        $this->documents($admin);
        $this->oficios($admin);
        $this->solicitudesCombustible($admin);
    }

    private function correspondencias(User $user): void
    {
        $remitentes = Remitente::all();
        $destinatarios = Destinatario::all();
        $asuntos = Asunto::all();
        $turnados = Turnado::all();

        if ($remitentes->isEmpty() || $destinatarios->isEmpty()) {
            return;
        }

        $correspondencias = [
            [
                'fecha' => '2026-06-01', 'tipo' => 'OFICIO',
                'remitente_id' => $remitentes[0]->id,
                'destinatario_id' => $destinatarios[0]->id,
                'asunto_id' => $asuntos[0]->id,
                'comentario' => 'SE SOLICITA INFORMACIÓN SOBRE LOS AVANCES DEL PROGRAMA ANUAL',
                'turnados' => [['turnado_id' => $turnados[0]->id, 'atender' => true, 'comentar' => false, 'conocimiento' => false, 'archivar' => false]],
            ],
            [
                'fecha' => '2026-06-03', 'tipo' => 'MEMORÁNDUM',
                'remitente_id' => $remitentes[1]->id,
                'destinatario_id' => $destinatarios[1]->id,
                'asunto_id' => $asuntos[1]->id,
                'comentario' => 'SE ASIGNA COMISIÓN OFICIAL AL PERSONAL DESIGNADO',
                'turnados' => [
                    ['turnado_id' => $turnados[0]->id, 'atender' => true, 'comentar' => false, 'conocimiento' => true, 'archivar' => false],
                    ['turnado_id' => $turnados[5]->id, 'atender' => false, 'comentar' => true, 'conocimiento' => true, 'archivar' => false],
                ],
            ],
            [
                'fecha' => '2026-06-05', 'tipo' => 'SOLICITUD',
                'remitente_id' => $remitentes[2]->id,
                'destinatario_id' => $destinatarios[2]->id,
                'asunto_id' => $asuntos[2]->id,
                'comentario' => 'SE REQUIERE MANTENIMIENTO PREVENTIVO A EQUIPOS DE BOMBEO',
                'turnados' => [
                    ['turnado_id' => $turnados[5]->id, 'atender' => true, 'comentar' => false, 'conocimiento' => false, 'archivar' => false],
                ],
            ],
            [
                'fecha' => '2026-06-08', 'tipo' => 'OFICIO',
                'remitente_id' => $remitentes[3]->id,
                'destinatario_id' => $destinatarios[3]->id,
                'asunto_id' => $asuntos[3]->id,
                'comentario' => 'SOLICITUD DE ABASTECIMIENTO DE COMBUSTIBLE PARA EL PARQUE VEHICULAR',
                'turnados' => [
                    ['turnado_id' => $turnados[6]->id, 'atender' => true, 'comentar' => false, 'conocimiento' => false, 'archivar' => false],
                    ['turnado_id' => $turnados[8]->id, 'atender' => false, 'comentar' => false, 'conocimiento' => true, 'archivar' => false],
                ],
            ],
            [
                'fecha' => '2026-06-10', 'tipo' => 'INFORME',
                'remitente_id' => $remitentes[4]->id,
                'destinatario_id' => $destinatarios[4]->id,
                'asunto_id' => $asuntos[4]->id,
                'comentario' => 'REPORTE DE ACTIVIDADES REALIZADAS DURANTE EL MES DE MAYO',
                'turnados' => [
                    ['turnado_id' => $turnados[0]->id, 'atender' => false, 'comentar' => true, 'conocimiento' => true, 'archivar' => true],
                ],
            ],
            [
                'fecha' => '2026-06-12', 'tipo' => 'OFICIO',
                'remitente_id' => $remitentes[5]->id,
                'destinatario_id' => $destinatarios[5]->id,
                'asunto_id' => $asuntos[5]->id,
                'comentario' => 'SOLICITUD DE MATERIALES PARA REPARACIONES URGENTES',
                'turnados' => [
                    ['turnado_id' => $turnados[9]->id, 'atender' => true, 'comentar' => false, 'conocimiento' => false, 'archivar' => false],
                    ['turnado_id' => $turnados[7]->id, 'atender' => false, 'comentar' => true, 'conocimiento' => false, 'archivar' => false],
                ],
            ],
            [
                'fecha' => '2026-06-15', 'tipo' => 'NOTIFICACIÓN',
                'remitente_id' => $remitentes[6]->id,
                'destinatario_id' => $destinatarios[6]->id,
                'asunto_id' => $asuntos[9]->id,
                'comentario' => 'NOTIFICACIÓN DE ASIGNACIÓN DE RECURSOS PARA EL PRÓXIMO TRIMESTRE',
                'turnados' => [
                    ['turnado_id' => $turnados[0]->id, 'atender' => true, 'comentar' => false, 'conocimiento' => true, 'archivar' => false],
                    ['turnado_id' => $turnados[1]->id, 'atender' => false, 'comentar' => false, 'conocimiento' => true, 'archivar' => false],
                    ['turnado_id' => $turnados[10]->id, 'atender' => false, 'comentar' => false, 'conocimiento' => false, 'archivar' => true],
                ],
            ],
            [
                'fecha' => '2026-06-18', 'tipo' => 'OFICIO',
                'remitente_id' => $remitentes[7]->id,
                'destinatario_id' => $destinatarios[7]->id,
                'asunto_id' => $asuntos[6]->id,
                'comentario' => 'INFORME MENSUAL DE ACTIVIDADES CORRESPONDIENTE AL MES DE JUNIO',
                'turnados' => [
                    ['turnado_id' => $turnados[0]->id, 'atender' => false, 'comentar' => true, 'conocimiento' => true, 'archivar' => true],
                ],
            ],
            [
                'fecha' => '2026-06-20', 'tipo' => 'SOLICITUD',
                'remitente_id' => $remitentes[8]->id,
                'destinatario_id' => $destinatarios[0]->id,
                'asunto_id' => $asuntos[7]->id,
                'comentario' => 'SOLICITUD DE PASE DE SALIDA PARA PERSONAL DE LA SUBDIRECCIÓN',
                'turnados' => [
                    ['turnado_id' => $turnados[0]->id, 'atender' => true, 'comentar' => false, 'conocimiento' => false, 'archivar' => false],
                ],
            ],
            [
                'fecha' => '2026-06-22', 'tipo' => 'OFICIO',
                'remitente_id' => $remitentes[9]->id,
                'destinatario_id' => $destinatarios[1]->id,
                'asunto_id' => $asuntos[8]->id,
                'comentario' => 'NOTIFICACIÓN DE PERÍODO VACACIONAL APROBADO',
                'turnados' => [
                    ['turnado_id' => $turnados[10]->id, 'atender' => false, 'comentar' => false, 'conocimiento' => false, 'archivar' => true],
                ],
            ],
        ];

        foreach ($correspondencias as $data) {
            $turnadosData = $data['turnados'];
            unset($data['turnados']);

            $correspondencia = CorrespondenciaRecepcionada::create($data);

            foreach ($turnadosData as $turnadoData) {
                $turnado = Turnado::find($turnadoData['turnado_id']);
                if ($turnado) {
                    CorrespondenciaTurnado::create([
                        'correspondencia_id' => $correspondencia->id,
                        'turnado_id' => $turnado->id,
                        'turnado_nombre' => $turnado->nombre,
                        'atender' => $turnadoData['atender'],
                        'comentar' => $turnadoData['comentar'],
                        'conocimiento' => $turnadoData['conocimiento'],
                        'archivar' => $turnadoData['archivar'],
                    ]);
                }
            }
        }
    }

    private function folders(User $user): void
    {
        $folders = [
            ['name' => 'DOCUMENTOS OFICIALES', 'user_id' => $user->id, 'parent_id' => null],
            ['name' => 'INFORMES', 'user_id' => $user->id, 'parent_id' => null],
            ['name' => 'SOLICITUDES', 'user_id' => $user->id, 'parent_id' => null],
        ];

        foreach ($folders as $folder) {
            Folder::firstOrCreate(
                ['name' => $folder['name'], 'user_id' => $user->id],
                $folder
            );
        }
    }

    private function documents(User $user): void
    {
        $folders = Folder::where('user_id', $user->id)->pluck('id', 'name');

        $documents = [
            [
                'title' => 'Plan Anual de Trabajo 2026',
                'description' => 'Documento que contiene el plan anual de actividades y objetivos.',
                'file_path' => 'demo/plan-anual-2026.pdf',
                'mime_type' => 'application/pdf',
                'size' => 2048000,
                'folder_id' => $folders['DOCUMENTOS OFICIALES'] ?? null,
            ],
            [
                'title' => 'Informe de Actividades Mayo 2026',
                'description' => 'Reporte detallado de las actividades realizadas durante el mes de mayo.',
                'file_path' => 'demo/informe-mayo-2026.pdf',
                'mime_type' => 'application/pdf',
                'size' => 1536000,
                'folder_id' => $folders['INFORMES'] ?? null,
            ],
            [
                'title' => 'Solicitud de Materiales',
                'description' => 'Formato de solicitud de materiales para mantenimiento.',
                'file_path' => 'demo/solicitud-materiales.xlsx',
                'mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'size' => 512000,
                'folder_id' => $folders['SOLICITUDES'] ?? null,
            ],
            [
                'title' => 'Reglamento Interior',
                'description' => 'Reglamento interior de la dependencia actualizado.',
                'file_path' => 'demo/reglamento-interior.pdf',
                'mime_type' => 'application/pdf',
                'size' => 3072000,
                'folder_id' => $folders['DOCUMENTOS OFICIALES'] ?? null,
            ],
            [
                'title' => 'Formato de Comisión',
                'description' => 'Formato oficial para solicitud de comisiones.',
                'file_path' => 'demo/formato-comision.docx',
                'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'size' => 256000,
                'folder_id' => $folders['SOLICITUDES'] ?? null,
            ],
        ];

        foreach ($documents as $doc) {
            Document::firstOrCreate(
                ['title' => $doc['title'], 'user_id' => $user->id],
                array_merge($doc, ['user_id' => $user->id])
            );
        }
    }

    private function oficios(User $user): void
    {
        $oficios = [
            [
                'tipo_oficio' => 'dia_extraordinario',
                'user_id' => $user->id,
                'numero_oficio' => 1,
                'dia_solicitado' => '2026-06-15',
                'nombres' => 'MARÍA ELENA',
                'apellidos' => 'LÓPEZ HERNÁNDEZ',
                'area_adscripcion' => 'SUBDIRECCIÓN GENERAL DE OPERACIÓN Y MANTENIMIENTO',
                'dias_totales' => 1,
            ],
            [
                'tipo_oficio' => 'pase_salida',
                'user_id' => $user->id,
                'numero_oficio' => 1,
                'dia_solicitado' => '2026-06-10',
                'nombres' => 'JUAN CARLOS',
                'apellidos' => 'PÉREZ GARCÍA',
                'area_adscripcion' => 'DIRECCIÓN GENERAL',
                'horas_solicitadas' => 4,
                'mes_solicitud' => 6,
                'fecha_pase' => '2026-06-10',
            ],
            [
                'tipo_oficio' => 'vacaciones',
                'user_id' => $user->id,
                'numero_oficio' => 2,
                'dia_solicitado' => '2026-07-01',
                'dia_fin' => '2026-07-15',
                'es_rango' => true,
                'nombres' => 'PEDRO ANTONIO',
                'apellidos' => 'MARTÍNEZ CRUZ',
                'area_adscripcion' => 'DEPARTAMENTO DE APOYO TÉCNICO',
                'dias_totales' => 15,
            ],
            [
                'tipo_oficio' => 'dia_extraordinario',
                'user_id' => $user->id,
                'numero_oficio' => 2,
                'dia_solicitado' => '2026-06-20',
                'dia_fin' => '2026-06-21',
                'es_rango' => true,
                'nombres' => 'ANA LAURA',
                'apellidos' => 'GONZÁLEZ MARTÍNEZ',
                'area_adscripcion' => 'SUBDIRECCIÓN DE OPERACIÓN',
                'dias_totales' => 2,
            ],
            [
                'tipo_oficio' => 'pase_salida',
                'user_id' => $user->id,
                'numero_oficio' => 2,
                'dia_solicitado' => '2026-06-25',
                'nombres' => 'MIGUEL ÁNGEL',
                'apellidos' => 'HERNÁNDEZ DÍAZ',
                'area_adscripcion' => 'SUBDIRECCIÓN DE MANTENIMIENTO',
                'horas_solicitadas' => 6,
                'mes_solicitud' => 6,
                'fecha_pase' => '2026-06-25',
            ],
        ];

        foreach ($oficios as $oficio) {
            Oficio::create($oficio);
        }
    }

    private function solicitudesCombustible(User $user): void
    {
        $area = AreaSolicitante::first();
        $unidad = Unidad::first();
        $chofer = Chofer::first();
        $directivo = Directivo::first();

        if (!$area || !$unidad || !$chofer || !$directivo) {
            return;
        }

        $solicitudes = [
            [
                'area_solicitante_id' => $area->id,
                'fecha' => '2026-06-01',
                'monto' => 1500.00,
                'unidad_id' => $unidad->id,
                'distancia_km' => 120.50,
                'kilometraje_inicial' => 15800.00,
                'kilometraje_final' => 15920.50,
                'solicita_tipo' => Chofer::class,
                'solicita_id' => $chofer->id,
                'autoriza_id' => $directivo->id,
                'recibe_tipo' => Chofer::class,
                'recibe_id' => $chofer->id,
                'actividades' => ['MANTENIMIENTO PREVENTIVO EN PLANTA POTABILIZADORA'],
            ],
            [
                'area_solicitante_id' => $area->id,
                'fecha' => '2026-06-10',
                'monto' => 2200.00,
                'unidad_id' => $unidad->id,
                'distancia_km' => 200.00,
                'kilometraje_inicial' => 15920.50,
                'kilometraje_final' => 16120.50,
                'solicita_tipo' => Chofer::class,
                'solicita_id' => $chofer->id,
                'autoriza_id' => $directivo->id,
                'recibe_tipo' => Chofer::class,
                'recibe_id' => $chofer->id,
                'actividades' => ['SUPERVISIÓN DE POZOS EN MUNICIPIOS', 'REVISIÓN DE EQUIPOS DE CLORACIÓN'],
            ],
            [
                'area_solicitante_id' => $area->id,
                'fecha' => '2026-06-20',
                'monto' => 1800.00,
                'unidad_id' => $unidad->id,
                'distancia_km' => 150.75,
                'kilometraje_inicial' => 16120.50,
                'kilometraje_final' => 16271.25,
                'solicita_tipo' => Chofer::class,
                'solicita_id' => $chofer->id,
                'autoriza_id' => $directivo->id,
                'recibe_tipo' => Chofer::class,
                'recibe_id' => $chofer->id,
                'actividades' => ['ATENCIÓN A REPORTE DE FUGA EN COL. CENTRO', 'REVISIÓN DE VÁLVULAS EN SECTOR 3'],
            ],
        ];

        foreach ($solicitudes as $data) {
            $actividades = $data['actividades'];
            unset($data['actividades']);

            $solicitud = SolicitudCombustible::create($data);

            foreach ($actividades as $i => $descripcion) {
                ActividadSolicitud::create([
                    'solicitud_combustible_id' => $solicitud->id,
                    'descripcion' => $descripcion,
                    'orden' => $i + 1,
                ]);
            }
        }
    }
}
