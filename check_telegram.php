<?php

require 'vendor/autoload.php';

use Illuminate\Support\Facades\Http;

echo "Finding Telegram services in SMMWiz...\n\n";

try {
    $response = Http::timeout(30)->post('https://smmwiz.com/api/v2', [
        'key' => '5b9b4d50c2156bf5bff68d3e482852b8',
        'action' => 'services',
    ]);
    
    $services = $response->json();
    
    echo "Found " . count($services) . " total services\n\n";
    echo "Telegram services:\n";
    echo "ID | Name | Rate\n";
    echo "---\n";
    
    $telegramServices = [];
    
    foreach ($services as $s) {
        $name = strtolower($s['name'] ?? '');
        if (strpos($name, 'telegram') !== false) {
            $telegramServices[] = $s;
            echo $s['service'] . " | " . $s['name'] . " | $" . $s['rate'] . "\n";
        }
    }
    
    echo "\nFound " . count($telegramServices) . " Telegram services\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}