<?php

// Usage: php scripts/check_doctor_settings.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Client;

echo "Checking doctor clients and their client_settings...\n\n";

$doctors = Client::where('niche', 'doctor')->with(['clientSetting', 'doctorProfile'])->get();

if ($doctors->isEmpty()) {
    echo "No clients with niche=doctor found.\n";
    exit(0);
}

foreach ($doctors as $client) {
    $cs = $client->clientSetting;
    $dp = $client->doctorProfile;

    echo "Client: {$client->id} - " . ($client->business_name ?? $client->name) . "\n";
    echo "  API Key: " . ($client->api_key ?? 'N/A') . "\n";
    echo "  Has doctor profile: " . ($dp ? 'yes' : 'no') . "\n";
    if ($dp) {
        echo "    Doctor name: " . ($dp->doctor_name ?? 'N/A') . "\n";
    }

    echo "  Has client_settings: " . ($cs ? 'yes' : 'no') . "\n";
    if ($cs) {
        echo "    tagline: " . ($cs->tagline ?? 'NULL') . "\n";
        echo "    phone: " . ($cs->phone ?? 'NULL') . "\n";
        echo "    address: " . ($cs->address ?? 'NULL') . "\n";
        echo "    clinic_email: " . ($cs->clinic_email ?? 'NULL') . "\n";
        echo "    hero_title: " . ($cs->hero_title ?? 'NULL') . "\n";
        echo "    cta_text: " . ($cs->cta_text ?? 'NULL') . "\n";
    }

    echo "\n";
}

echo "Done.\n";
