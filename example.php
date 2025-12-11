<?php
require_once 'vendor/autoload.php';

use paketdepo12\paketdepo21\AesaRadarSimulator;
use paketdepo12\paketdepo21\RadarParameters;
use paketdepo12\paketdepo21\Target;

echo "=== AESA Radar Hedef Tespit Simülasyonu ===\n\n";

// Radar parametrelerini ayarla
$radarConfig = [
    'frequency' => 10.0,    // 10 GHz (X-band)
    'power' => 1000.0,      // 1000 kW (güçlü AESA)
    'gain' => 45.0,         // 45 dB
    'beamWidth' => 3.0,     // 3 derece
    'maxRange' => 400.0,    // 400 km
    'minDetectableRcs' => 0.01,  // 0.01 m²
    'scanRate' => 10.0,     // 10 tarama/saniye
    'position' => [0, 0, 0] // Radar merkez konumda
];

$radarParams = new RadarParameters($radarConfig);
echo "Radar Parametreleri:\n";
echo "- Frekans: " . $radarParams->getFrequency() . " GHz\n";
echo "- Güç: " . $radarParams->getPower() . " kW\n";
echo "- Kazanç: " . $radarParams->getGain() . " dB\n";
echo "- Maksimum Menzil: " . $radarParams->getMaxRange() . " km\n\n";

// Simülatörü oluştur
$simulator = new AesaRadarSimulator($radarParams, 0.05); // 0.05 saatlik zaman adımı (3 dakika)

// Hedefleri ekle
echo "Hedefler Oluşturuluyor...\n";

// Hedef 1: Savaş uçağı
$target1 = new Target(
    1,
    [50, 50, 5],      // Pozisyon (km): 50km doğu, 50km kuzey, 5km yükseklik
    [500, 200, 0],    // Hız (km/h): 500km/h doğu, 200km/h kuzey
    5.0,              // RCS: 5 m² (savaş uçağı)
    'fighter_aircraft'
);
$simulator->addTarget($target1);
echo "- Hedef 1: Savaş Uçağı (RCS: 5 m²) - Pozisyon: [50, 50, 5] km\n";

// Hedef 2: Füze
$target2 = new Target(
    2,
    [100, 80, 3],     // Pozisyon
    [800, -100, -0.5], // Hız (füze hızlı)
    0.5,              // RCS: 0.5 m² (füze küçük)
    'missile'
);
$simulator->addTarget($target2);
echo "- Hedef 2: Füze (RCS: 0.5 m²) - Pozisyon: [100, 80, 3] km\n";

// Hedef 3: Drone
$target3 = new Target(
    3,
    [30, -40, 2],     // Pozisyon
    [100, 50, 0],     // Hız (drone yavaş)
    0.05,             // RCS: 0.05 m² (drone çok küçük)
    'drone'
);
$simulator->addTarget($target3);
echo "- Hedef 3: Drone (RCS: 0.05 m²) - Pozisyon: [30, -40, 2] km\n";

// Hedef 4: Ulaşım uçağı
$target4 = new Target(
    4,
    [200, 150, 10],   // Pozisyon (uzak)
    [400, 300, 0],    // Hız
    20.0,             // RCS: 20 m² (büyük uçak)
    'transport_aircraft'
);
$simulator->addTarget($target4);
echo "- Hedef 4: Ulaşım Uçağı (RCS: 20 m²) - Pozisyon: [200, 150, 10] km\n\n";

echo "=== Simülasyon Başlatılıyor ===\n\n";

// İlk tarama
echo "İlk Tarama Sonuçları:\n";
$detections = $simulator->scan();
echo "Tespit edilen hedef sayısı: " . count($detections) . "\n";

foreach ($detections as $i => $detection) {
    echo "\nTespit #" . ($i + 1) . ":\n";
    echo "  - Hedef ID: " . $detection['target']->getId() . "\n";
    echo "  - Tip: " . $detection['type'] . "\n";
    echo "  - Mesafe: " . round($detection['distance'], 2) . " km\n";
    echo "  - Pozisyon: [" 
         . round($detection['position'][0], 2) . ", "
         . round($detection['position'][1], 2) . ", "
         . round($detection['position'][2], 2) . "] km\n";
    echo "  - SNR: " . round($detection['snr'], 2) . " dB\n";
}

echo "\n\n=== Dinamik Simülasyon (1 saat) ===\n\n";

// Simülasyonu 1 saat boyunca çalıştır
$results = $simulator->run(1.0, function($time, $detections) {
    if (fmod($time, 0.25) < 0.05) { // Her 15 dakikada bir rapor
        echo "Zaman: " . round($time * 60, 1) . " dakika - ";
        echo "Tespit edilen hedef: " . count($detections) . "\n";
    }
});

echo "\n=== Simülasyon İstatistikleri ===\n";
$stats = $simulator->getStatistics();
echo "- Toplam hedef: " . $stats['total_targets'] . "\n";
echo "- Tespit edilen hedef: " . $stats['detected_targets'] . "\n";
echo "- Tespit oranı: " . round($stats['detection_rate'], 2) . "%\n";
echo "- Simülasyon süresi: " . round($stats['simulation_time'] * 60, 2) . " dakika\n";

echo "\n=== Son Durum ===\n";
$finalDetections = $simulator->getDetectedTargets();
foreach ($finalDetections as $i => $detection) {
    echo "\nHedef #" . $detection['target']->getId() . " (" . $detection['type'] . "):\n";
    echo "  - Son pozisyon: [" 
         . round($detection['position'][0], 2) . ", "
         . round($detection['position'][1], 2) . ", "
         . round($detection['position'][2], 2) . "] km\n";
    echo "  - Mesafe: " . round($detection['distance'], 2) . " km\n";
    echo "  - Hız: [" 
         . round($detection['velocity'][0], 2) . ", "
         . round($detection['velocity'][1], 2) . ", "
         . round($detection['velocity'][2], 2) . "] km/h\n";
}

echo "\n=== Simülasyon Tamamlandı ===\n";
