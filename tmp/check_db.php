<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach (Illuminate\Support\Facades\DB::select('DESCRIBE products') as $col) {
    echo $col->Field . " | " . $col->Type . " | " . $col->Null . " | " . $col->Default . "\n";
}
echo "----\n";
foreach (Illuminate\Support\Facades\DB::select('DESCRIBE categories') as $col) {
    echo $col->Field . " | " . $col->Type . " | " . $col->Null . " | " . $col->Default . "\n";
}
