<?php
// Kapsamlı demo - composer olmadan çalışır
require_once 'src/RadarParameters.php';
require_once 'src/Target.php';
require_once 'src/AesaRadarSimulator.php';

use paketdepo12\paketdepo21\AesaRadarSimulator;
use paketdepo12\paketdepo21\RadarParameters;
use paketdepo12\paketdepo21\Target;

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║      AESA Radar Hedef Tespit Simülasyonu - Tam Demo      ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Güçlü bir AESA radar konfigürasyonu
$radarParams = new RadarParameters([
    'frequency' => 10.0,
    'power' => 1000.0,
    'gain' => 45.0,
    'maxRange' => 400.0,
    'minDetectableRcs' => 0.01,
    'position' => [0, 0, 0]
]);

echo "📡 Radar Sistemi Başlatıldı\n";
echo "   ├─ Frekans: " . $radarParams->getFrequency() . " GHz (X-band)\n";
echo "   ├─ Güç: " . $radarParams->getPower() . " kW\n";
echo "   ├─ Kazanç: " . $radarParams->getGain() . " dB\n";
echo "   ├─ Maksimum Menzil: " . $radarParams->getMaxRange() . " km\n";
echo "   └─ Min. Tespit RCS: " . $radarParams->getMinDetectableRcs() . " m²\n\n";

$simulator = new AesaRadarSimulator($radarParams, 0.02); // 0.02 saat = 1.2 dakika

echo "🎯 Hedefler Yükleniyor...\n\n";

// Senaryo: Yaklaşan farklı tipte hedefler
$targets = [
    new Target(1, [40, 30, 5], [600, 400, 0], 5.0, 'fighter_aircraft'),
    new Target(2, [60, 20, 3], [900, -200, -0.5], 0.8, 'missile'),
    new Target(3, [25, -15, 2], [150, 80, 0], 0.1, 'drone'),
    new Target(4, [80, 60, 8], [500, 500, 0], 15.0, 'transport_aircraft'),
    new Target(5, [15, 10, 1], [-100, -50, 0], 0.05, 'small_drone'),
];

foreach ($targets as $i => $target) {
    $simulator->addTarget($target);
    $pos = $target->getPosition();
    $vel = $target->getVelocity();
    $dist = $target->getDistanceFrom($radarParams->getPosition());
    
    echo "   Hedef #" . ($i + 1) . " - " . strtoupper(str_replace('_', ' ', $target->getType())) . "\n";
    echo "      ├─ Başlangıç Pozisyonu: [" . $pos[0] . ", " . $pos[1] . ", " . $pos[2] . "] km\n";
    echo "      ├─ Hız Vektörü: [" . $vel[0] . ", " . $vel[1] . ", " . $vel[2] . "] km/h\n";
    echo "      ├─ RCS: " . $target->getRcs() . " m²\n";
    echo "      └─ İlk Mesafe: " . round($dist, 2) . " km\n\n";
}

echo "═══════════════════════════════════════════════════════════\n";
echo "🔍 İLK RADAR TARAMASI\n";
echo "═══════════════════════════════════════════════════════════\n\n";

$detections = $simulator->scan();

if (count($detections) > 0) {
    echo "✅ TESPIT EDİLEN HEDEFLER: " . count($detections) . "/" . count($targets) . "\n\n";
    
    foreach ($detections as $i => $detection) {
        echo "┌─ Tespit #" . ($i + 1) . " ────────────────────────────────────────\n";
        echo "│  Hedef ID: " . $detection['target']->getId() . "\n";
        echo "│  Tip: " . strtoupper(str_replace('_', ' ', $detection['type'])) . "\n";
        echo "│  Pozisyon: [" 
             . round($detection['position'][0], 1) . ", "
             . round($detection['position'][1], 1) . ", "
             . round($detection['position'][2], 1) . "] km\n";
        echo "│  Mesafe: " . round($detection['distance'], 2) . " km\n";
        echo "│  RCS: " . $detection['rcs'] . " m²\n";
        echo "│  SNR: " . round($detection['snr'], 2) . " dB\n";
        echo "│  Hız: " . round(sqrt(
            pow($detection['velocity'][0], 2) + 
            pow($detection['velocity'][1], 2) + 
            pow($detection['velocity'][2], 2)
        ), 0) . " km/h\n";
        echo "└────────────────────────────────────────────────────────\n\n";
    }
} else {
    echo "⚠️  Hiç hedef tespit edilemedi!\n\n";
}

echo "═══════════════════════════════════════════════════════════\n";
echo "⏱️  DİNAMİK SİMÜLASYON (20 Zaman Adımı)\n";
echo "═══════════════════════════════════════════════════════════\n\n";

$maxDetected = 0;
$detectionHistory = [];

for ($step = 1; $step <= 20; $step++) {
    $detections = $simulator->step();
    $time = $simulator->getSimulationTime();
    $count = count($detections);
    
    $detectionHistory[] = $count;
    if ($count > $maxDetected) {
        $maxDetected = $count;
    }
    
    // Her 5 adımda detaylı rapor
    if ($step % 5 == 0 || $step == 1) {
        echo "⏰ T+" . round($time * 60, 1) . " dakika: ";
        echo "Tespit = " . $count . " hedef";
        
        if ($count > 0) {
            echo " (";
            $distances = array_map(function($d) {
                return round($d['distance'], 1) . "km";
            }, $detections);
            echo implode(", ", $distances);
            echo ")";
        }
        echo "\n";
    } else {
        echo "⏰ T+" . round($time * 60, 1) . " dk: " . $count . " hedef\n";
    }
}

echo "\n═══════════════════════════════════════════════════════════\n";
echo "📊 SİMÜLASYON İSTATİSTİKLERİ\n";
echo "═══════════════════════════════════════════════════════════\n\n";

$stats = $simulator->getStatistics();
$avgDetections = array_sum($detectionHistory) / count($detectionHistory);

echo "📈 Genel Durum:\n";
echo "   ├─ Toplam Hedef: " . $stats['total_targets'] . "\n";
echo "   ├─ Son Taramada Tespit: " . $stats['detected_targets'] . "\n";
echo "   ├─ Maksimum Eş Zamanlı Tespit: " . $maxDetected . "\n";
echo "   ├─ Ortalama Tespit: " . round($avgDetections, 2) . "\n";
echo "   ├─ Son Tespit Oranı: " . round($stats['detection_rate'], 1) . "%\n";
echo "   └─ Toplam Simülasyon Süresi: " . round($stats['simulation_time'] * 60, 1) . " dakika\n\n";

echo "📉 Tespit Geçmişi: [";
echo implode(", ", $detectionHistory);
echo "]\n\n";

$finalDetections = $simulator->getDetectedTargets();
if (count($finalDetections) > 0) {
    echo "🎯 SON DURUM - Aktif Hedefler:\n\n";
    foreach ($finalDetections as $detection) {
        $pos = $detection['position'];
        echo "   • Hedef #" . $detection['target']->getId() 
             . " (" . $detection['type'] . "): "
             . round($detection['distance'], 1) . " km - "
             . "[" . round($pos[0], 1) . ", " . round($pos[1], 1) . ", " . round($pos[2], 1) . "] km\n";
    }
} else {
    echo "🎯 SON DURUM: Radar menzilinde aktif hedef yok\n";
}

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║            Simülasyon Başarıyla Tamamlandı! ✅            ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
