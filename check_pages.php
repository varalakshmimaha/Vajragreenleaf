<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$pages = \App\Models\Page::all();
foreach ($pages as $page) {
    echo "ID: {$page->id}, Title: {$page->title}, Slug: {$page->slug}, Active: {$page->is_active}, Homepage: {$page->is_homepage}\n";
}
