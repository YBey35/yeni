# AESA Radar Hedef Tespit Simülasyonu

Bu paket, bir AESA (Active Electronically Scanned Array) radar sistemi için hedef tespit simülasyonu sağlar.

## Özellikler

- 🎯 Gerçekçi radar parametreleri (frekans, güç, kazanç, menzil)
- 📡 Çoklu hedef tespiti ve takibi
- 📊 SNR (Signal-to-Noise Ratio) hesaplaması
- 🚀 Dinamik simülasyon (hedeflerin zaman içinde hareketi)
- ✈️ Farklı hedef tipleri (uçak, füze, drone, vb.)
- 📈 Simülasyon istatistikleri ve raporlama

## Kurulum

```bash
composer require paketdepo12/paketdepo21
```

## Kullanım

### Temel Kullanım

```php
<?php
require_once 'vendor/autoload.php';

use paketdepo12\paketdepo21\AesaRadarSimulator;
use paketdepo12\paketdepo21\RadarParameters;
use paketdepo12\paketdepo21\Target;

// Radar parametrelerini ayarla
$radarParams = new RadarParameters([
    'frequency' => 10.0,    // 10 GHz (X-band)
    'power' => 1000.0,      // 1000 kW (güçlü AESA)
    'gain' => 45.0,         // 45 dB
    'maxRange' => 400.0,    // 400 km
    'position' => [0, 0, 0] // Radar konumu
]);

// Simülatörü oluştur
$simulator = new AesaRadarSimulator($radarParams);

// Hedef ekle
$target = new Target(
    1,                    // Hedef ID
    [50, 50, 5],         // Pozisyon [x, y, z] km
    [500, 200, 0],       // Hız [vx, vy, vz] km/h
    5.0,                 // RCS (Radar Cross Section) m²
    'fighter_aircraft'   // Hedef tipi
);
$simulator->addTarget($target);

// Tarama yap
$detections = $simulator->scan();
foreach ($detections as $detection) {
    echo "Hedef tespit edildi!\n";
    echo "Mesafe: " . $detection['distance'] . " km\n";
    echo "SNR: " . $detection['snr'] . " dB\n";
}
```

### Dinamik Simülasyon

```php
// Simülasyonu 1 saat boyunca çalıştır
$results = $simulator->run(1.0, function($time, $detections) {
    echo "Zaman: " . ($time * 60) . " dakika\n";
    echo "Tespit: " . count($detections) . " hedef\n";
});

// İstatistikleri al
$stats = $simulator->getStatistics();
echo "Tespit oranı: " . $stats['detection_rate'] . "%\n";
```

### Çoklu Hedef Senaryosu

```php
// Birden fazla hedef ekle
$targets = [
    new Target(1, [50, 50, 5], [500, 200, 0], 5.0, 'fighter_aircraft'),
    new Target(2, [100, 80, 3], [800, -100, -0.5], 0.5, 'missile'),
    new Target(3, [30, -40, 2], [100, 50, 0], 0.05, 'drone'),
];
$simulator->addTargets($targets);

// Tarama yap ve sonuçları analiz et
$detections = $simulator->scan();
```

## Sınıflar

### AesaRadarSimulator

Ana simülatör sınıfı. Radar taraması ve hedef tespiti yapar.

**Metotlar:**
- `addTarget(Target $target)` - Hedef ekler
- `addTargets(array $targets)` - Çoklu hedef ekler
- `scan()` - Radar taraması yapar
- `step()` - Simülasyonu bir adım ilerletir
- `run($duration, $callback)` - Simülasyonu çalıştırır
- `getStatistics()` - İstatistikleri döndürür
- `reset()` - Simülasyonu sıfırlar

### RadarParameters

Radar parametrelerini tutar.

**Parametreler:**
- `frequency` - Frekans (GHz)
- `power` - Güç (kW)
- `gain` - Kazanç (dB)
- `beamWidth` - Işın genişliği (derece)
- `maxRange` - Maksimum menzil (km)
- `minDetectableRcs` - Minimum tespit edilebilir RCS (m²)
- `scanRate` - Tarama hızı (tarama/saniye)
- `position` - Radar pozisyonu [x, y, z] (km)

### Target

Hedef nesnelerini temsil eder.

**Özellikler:**
- `id` - Hedef ID
- `position` - Pozisyon [x, y, z] (km)
- `velocity` - Hız vektörü [vx, vy, vz] (km/h)
- `rcs` - Radar Cross Section (m²)
- `type` - Hedef tipi

## Örnek Çalıştırma

Tam örnek için `example.php` dosyasını çalıştırın:

```bash
php example.php
```

## Teknik Detaylar

### Radar Denklemi

Simülatör, hedef tespiti için radar denklemini kullanır:

```
R = [(Pt × G² × λ² × σ) / ((4π)³ × Pmin)]^(1/4)
```

Burada:
- R = Maksimum tespit mesafesi
- Pt = Verici gücü
- G = Anten kazancı
- λ = Dalga boyu
- σ = Hedef RCS
- Pmin = Minimum tespit gücü

### SNR Hesaplaması

Signal-to-Noise Ratio (Sinyal-Gürültü Oranı):

```
SNR = 10 × log10(Alınan Güç / Gürültü Gücü)
```

### Hedef Tipleri

- `fighter_aircraft` - Savaş uçağı (RCS: 1-10 m²)
- `transport_aircraft` - Ulaşım uçağı (RCS: 10-100 m²)
- `missile` - Füze (RCS: 0.1-1 m²)
- `drone` - Drone/İHA (RCS: 0.01-0.1 m²)

## Lisans

MIT

## Yazar

Yiğit Bey (ybayramuni@gmail.com)