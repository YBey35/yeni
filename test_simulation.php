<?php
// Test simülasyonu - composer olmadan çalışır
require_once 'src/RadarParameters.php';
require_once 'src/Target.php';
require_once 'src/AesaRadarSimulator.php';

use paketdepo12\paketdepo21\AesaRadarSimulator;
use paketdepo12\paketdepo21\RadarParameters;
use paketdepo12\paketdepo21\Target;

echo "=== AESA Radar Hedef Tespit Simülasyonu - Test ===\n\n";

// Radar parametrelerini ayarla
$radarParams = new RadarParameters([
    'frequency' => 10.0,
    'power' => 1000.0,
    'gain' => 45.0,
    'maxRange' => 400.0,
    'position' => [0, 0, 0]
]);

echo "✓ Radar parametreleri oluşturuldu\n";
echo "  - Frekans: " . $radarParams->getFrequency() . " GHz\n";
echo "  - Maksimum Menzil: " . $radarParams->getMaxRange() . " km\n\n";

// Simülatör oluştur
$simulator = new AesaRadarSimulator($radarParams);
echo "✓ Simülatör oluşturuldu\n\n";

// Hedefler ekle
echo "Hedefler ekleniyor...\n";

$target1 = new Target(1, [50, 50, 5], [500, 200, 0], 5.0, 'fighter_aircraft');
$simulator->addTarget($target1);
echo "✓ Hedef 1: Savaş Uçağı - Pozisyon: [50, 50, 5] km, RCS: 5 m²\n";

$target2 = new Target(2, [100, 80, 3], [800, -100, -0.5], 0.5, 'missile');
$simulator->addTarget($target2);
echo "✓ Hedef 2: Füze - Pozisyon: [100, 80, 3] km, RCS: 0.5 m²\n";

$target3 = new Target(3, [30, -40, 2], [100, 50, 0], 0.05, 'drone');
$simulator->addTarget($target3);
echo "✓ Hedef 3: Drone - Pozisyon: [30, -40, 2] km, RCS: 0.05 m²\n\n";

// İlk tarama
echo "=== İlk Radar Taraması ===\n";
$detections = $simulator->scan();

if (count($detections) > 0) {
    echo "✓ Tespit edilen hedef sayısı: " . count($detections) . "\n\n";
    
    foreach ($detections as $i => $detection) {
        echo "Tespit #" . ($i + 1) . ":\n";
        echo "  - Hedef ID: " . $detection['target']->getId() . "\n";
        echo "  - Tip: " . $detection['type'] . "\n";
        echo "  - Mesafe: " . round($detection['distance'], 2) . " km\n";
        echo "  - SNR: " . round($detection['snr'], 2) . " dB\n";
        echo "  - RCS: " . $detection['rcs'] . " m²\n\n";
    }
} else {
    echo "⚠ Hiç hedef tespit edilemedi\n\n";
}

// Dinamik simülasyon testi
echo "=== Dinamik Simülasyon (5 adım) ===\n";
for ($i = 0; $i < 5; $i++) {
    $detections = $simulator->step();
    $time = $simulator->getSimulationTime();
    echo "Zaman: " . round($time * 60, 1) . " dakika - Tespit: " . count($detections) . " hedef\n";
}
echo "\n";

// İstatistikler
echo "=== Simülasyon İstatistikleri ===\n";
$stats = $simulator->getStatistics();
echo "✓ Toplam hedef: " . $stats['total_targets'] . "\n";
echo "✓ Tespit edilen hedef: " . $stats['detected_targets'] . "\n";
echo "✓ Tespit oranı: " . round($stats['detection_rate'], 2) . "%\n";
echo "✓ Simülasyon süresi: " . round($stats['simulation_time'] * 60, 2) . " dakika\n\n";

echo "=== Test Başarılı! ===\n";
