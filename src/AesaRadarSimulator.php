<?php
namespace paketdepo12\paketdepo21;

/**
 * AesaRadarSimulator - AESA Radar Hedef Tespit Simülasyonu
 * 
 * Bu sınıf, bir Active Electronically Scanned Array (AESA) radar sisteminin
 * hedef tespit simülasyonunu gerçekleştirir.
 */
class AesaRadarSimulator {
    private $radarParams;
    private $targets;
    private $detectedTargets;
    private $simulationTime;
    private $timeStep;
    
    public function __construct(RadarParameters $radarParams, $timeStep = 0.1) {
        $this->radarParams = $radarParams;
        $this->targets = [];
        $this->detectedTargets = [];
        $this->simulationTime = 0;
        $this->timeStep = $timeStep; // saat cinsinden
    }
    
    /**
     * Simülasyona hedef ekler
     */
    public function addTarget(Target $target) {
        $this->targets[] = $target;
    }
    
    /**
     * Birden fazla hedef ekler
     */
    public function addTargets(array $targets) {
        foreach ($targets as $target) {
            $this->addTarget($target);
        }
    }
    
    /**
     * Radar taraması yapar ve hedefleri tespit eder
     */
    public function scan() {
        $this->detectedTargets = [];
        $radarPosition = $this->radarParams->getPosition();
        
        foreach ($this->targets as $target) {
            $distance = $target->getDistanceFrom($radarPosition);
            $targetRcs = $target->getRcs();
            
            // Hedef tespit kontrolü
            if ($this->canDetect($target, $distance)) {
                $detectionData = [
                    'target' => $target,
                    'distance' => $distance,
                    'position' => $target->getPosition(),
                    'velocity' => $target->getVelocity(),
                    'rcs' => $targetRcs,
                    'type' => $target->getType(),
                    'snr' => $this->calculateSNR($target, $distance),
                    'timestamp' => $this->simulationTime
                ];
                
                $this->detectedTargets[] = $detectionData;
            }
        }
        
        return $this->detectedTargets;
    }
    
    /**
     * Hedefin tespit edilip edilemeyeceğini kontrol eder
     */
    private function canDetect(Target $target, $distance) {
        // Maksimum menzil kontrolü
        if ($distance > $this->radarParams->getMaxRange()) {
            return false;
        }
        
        // Minimum RCS kontrolü
        if ($target->getRcs() < $this->radarParams->getMinDetectableRcs()) {
            return false;
        }
        
        // Radar denklemi ile tespit kontrolü
        $maxDetectionRange = $this->radarParams->calculateMaxDetectionRange($target->getRcs());
        
        // Gürültü faktörü ekle (gerçekçilik için) - mt_rand daha iyi rastgelelik sağlar
        $noiseMargin = 1.0 + (mt_rand(-10, 10) / 100); // ±10% gürültü
        
        return $distance <= ($maxDetectionRange * $noiseMargin);
    }
    
    /**
     * Signal-to-Noise Ratio (SNR) hesaplar
     */
    private function calculateSNR(Target $target, $distance) {
        // SNR hesaplaması - gain dB'den lineer'e çevrilir
        $gainLinear = pow(10, $this->radarParams->getGain() / 10);
        $powerWatts = $this->radarParams->getPower() * 1000; // kW'den W'a
        
        $receivedPower = ($powerWatts * $gainLinear * $target->getRcs()) 
                        / pow($distance * 1000, 4); // km'den m'ye
        
        // Sistem gürültü gücü (tipik bir değer)
        $noisePower = 1e-12; // -90 dBm yaklaşık
        
        return 10 * log10($receivedPower / $noisePower);
    }
    
    /**
     * Simülasyonu bir zaman adımı ilerletir
     */
    public function step() {
        // Hedeflerin pozisyonlarını güncelle
        foreach ($this->targets as $target) {
            $target->updatePosition($this->timeStep);
        }
        
        // Simülasyon zamanını güncelle
        $this->simulationTime += $this->timeStep;
        
        // Tarama yap
        return $this->scan();
    }
    
    /**
     * Simülasyonu belirli bir süre boyunca çalıştırır
     */
    public function run($duration, $callback = null) {
        $steps = (int)($duration / $this->timeStep);
        $results = [];
        
        for ($i = 0; $i < $steps; $i++) {
            $detections = $this->step();
            $results[] = [
                'time' => $this->simulationTime,
                'detections' => $detections,
                'target_count' => count($detections)
            ];
            
            // Callback varsa çağır
            if ($callback && is_callable($callback)) {
                $callback($this->simulationTime, $detections);
            }
        }
        
        return $results;
    }
    
    /**
     * Tespit edilen hedefleri döndürür
     */
    public function getDetectedTargets() {
        return $this->detectedTargets;
    }
    
    /**
     * Tüm hedefleri döndürür
     */
    public function getTargets() {
        return $this->targets;
    }
    
    /**
     * Simülasyon zamanını döndürür
     */
    public function getSimulationTime() {
        return $this->simulationTime;
    }
    
    /**
     * Radar parametrelerini döndürür
     */
    public function getRadarParameters() {
        return $this->radarParams;
    }
    
    /**
     * Simülasyonu sıfırlar
     */
    public function reset() {
        $this->targets = [];
        $this->detectedTargets = [];
        $this->simulationTime = 0;
    }
    
    /**
     * Simülasyon istatistiklerini döndürür
     */
    public function getStatistics() {
        $totalTargets = count($this->targets);
        $detectedCount = count($this->detectedTargets);
        
        return [
            'total_targets' => $totalTargets,
            'detected_targets' => $detectedCount,
            'detection_rate' => $totalTargets > 0 ? ($detectedCount / $totalTargets) * 100 : 0,
            'simulation_time' => $this->simulationTime,
            'radar_position' => $this->radarParams->getPosition(),
            'radar_max_range' => $this->radarParams->getMaxRange()
        ];
    }
}
