<?php
namespace paketdepo12\paketdepo21;

/**
 * RadarParameters sınıfı - AESA radar parametrelerini tutar
 */
class RadarParameters {
    private $frequency; // GHz cinsinden
    private $power; // kW cinsinden
    private $gain; // dB cinsinden
    private $beamWidth; // derece cinsinden
    private $maxRange; // km cinsinden
    private $minDetectableRcs; // m² cinsinden
    private $scanRate; // saniye başına tarama sayısı
    private $position; // [x, y, z] radar konumu (km)
    
    public function __construct($config = []) {
        // Varsayılan değerler (tipik bir AESA radar için)
        $this->frequency = $config['frequency'] ?? 10.0; // X-band
        $this->power = $config['power'] ?? 1000.0; // 1000 kW (güçlü AESA)
        $this->gain = $config['gain'] ?? 45.0; // 45 dB
        $this->beamWidth = $config['beamWidth'] ?? 3.0; // 3 derece
        $this->maxRange = $config['maxRange'] ?? 400.0; // 400 km
        $this->minDetectableRcs = $config['minDetectableRcs'] ?? 0.01; // 0.01 m²
        $this->scanRate = $config['scanRate'] ?? 10.0; // 10 tarama/saniye
        $this->position = $config['position'] ?? [0, 0, 0];
    }
    
    public function getFrequency() {
        return $this->frequency;
    }
    
    public function getPower() {
        return $this->power;
    }
    
    public function getGain() {
        return $this->gain;
    }
    
    public function getBeamWidth() {
        return $this->beamWidth;
    }
    
    public function getMaxRange() {
        return $this->maxRange;
    }
    
    public function getMinDetectableRcs() {
        return $this->minDetectableRcs;
    }
    
    public function getScanRate() {
        return $this->scanRate;
    }
    
    public function getPosition() {
        return $this->position;
    }
    
    /**
     * Radar denklemine göre maksimum tespit mesafesini hesaplar
     */
    public function calculateMaxDetectionRange($targetRcs) {
        // Radar denklemi: R = [(Pt * G² * λ² * σ) / ((4π)³ * Pmin)]^(1/4)
        // Basitleştirilmiş hesaplama - gerçekçi sonuçlar için
        
        // Işık hızı sabiti kullanarak dalga boyu hesapla
        $speedOfLight = 299792458; // m/s
        $wavelength = $speedOfLight / ($this->frequency * 1e9); // metre
        
        $gainLinear = pow(10, $this->gain / 10); // dB'den lineer'e
        
        // Minimum tespit gücü (gerçekçi bir değer)
        $minPower = 1e-13; // -100 dBm yaklaşık
        
        $numerator = $this->power * 1000 * pow($gainLinear, 2) * pow($wavelength, 2) * $targetRcs;
        $denominator = pow(4 * pi(), 3) * $minPower;
        
        // Sonuç metre cinsinden, km'ye çevir
        return pow($numerator / $denominator, 0.25) / 1000;
    }
}
