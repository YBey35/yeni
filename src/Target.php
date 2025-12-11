<?php
namespace paketdepo12\paketdepo21;

/**
 * Target sınıfı - Radar tarafından tespit edilecek hedefleri temsil eder
 */
class Target {
    private $id;
    private $position; // [x, y, z] koordinatları (km)
    private $velocity; // [vx, vy, vz] hız vektörü (km/h)
    private $rcs; // Radar Cross Section (m²)
    private $type; // Hedef tipi (aircraft, missile, drone, etc.)
    
    public function __construct($id, $position, $velocity, $rcs, $type = 'unknown') {
        $this->id = $id;
        $this->position = $position;
        $this->velocity = $velocity;
        $this->rcs = $rcs;
        $this->type = $type;
    }
    
    public function getId() {
        return $this->id;
    }
    
    public function getPosition() {
        return $this->position;
    }
    
    public function getVelocity() {
        return $this->velocity;
    }
    
    public function getRcs() {
        return $this->rcs;
    }
    
    public function getType() {
        return $this->type;
    }
    
    /**
     * Hedefe olan mesafeyi hesaplar
     */
    public function getDistanceFrom($radarPosition) {
        $dx = $this->position[0] - $radarPosition[0];
        $dy = $this->position[1] - $radarPosition[1];
        $dz = $this->position[2] - $radarPosition[2];
        
        return sqrt($dx*$dx + $dy*$dy + $dz*$dz);
    }
    
    /**
     * Hedefin pozisyonunu günceller (zaman adımına göre)
     */
    public function updatePosition($timeStep) {
        // timeStep saat cinsinden
        $this->position[0] += $this->velocity[0] * $timeStep;
        $this->position[1] += $this->velocity[1] * $timeStep;
        $this->position[2] += $this->velocity[2] * $timeStep;
    }
}
