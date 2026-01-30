<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Themes count: " . \App\Models\Theme::count() . "\n";
echo "Pages count: " . \App\Models\Page::count() . "\n";
echo "Users count: " . \App\Models\User::count() . "\n";
