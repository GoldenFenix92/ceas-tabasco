<?php

use App\Models\Remitente;
use App\Models\Destinatario;
use App\Models\Asunto;
use Illuminate\Support\Facades\Schema;

echo "Checking database schema...\n";
$tables = ['remitentes', 'destinatarios', 'asuntos'];
foreach ($tables as $table) {
    if (Schema::hasColumn($table, 'orden')) {
        echo "PASS: '$table' table has 'orden' column.\n";
    } else {
        echo "FAIL: '$table' table MISSING 'orden' column.\n";
    }
}

echo "Checking model configuration...\n";
$models = [
    'Remitente' => new Remitente(),
    'Destinatario' => new Destinatario(),
    'Asunto' => new Asunto()
];

foreach ($models as $name => $model) {
    if (in_array('orden', $model->getFillable())) {
        echo "PASS: $name model has 'orden' in fillable.\n";
    } else {
        echo "FAIL: $name model MISSING 'orden' in fillable.\n";
    }
}
