<?php

use App\Models\Turnado;
use Illuminate\Support\Facades\Schema;

echo "Checking database schema...\n";
if (Schema::hasColumn('turnados', 'orden')) {
    echo "PASS: 'turnados' table has 'orden' column.\n";
} else {
    echo "FAIL: 'turnados' table MISSING 'orden' column.\n";
}

echo "Checking model configuration...\n";
$turnado = new Turnado();
if (in_array('orden', $turnado->getFillable())) {
    echo "PASS: Turnado model has 'orden' in fillable.\n";
} else {
    echo "FAIL: Turnado model MISSING 'orden' in fillable.\n";
}
