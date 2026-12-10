<?php
namespace App;

class Circle extends Shape {
    private float $radius;
    
    public function __construct(float $radius) {
        $this->radius = $radius;
    }
    
    public function area(): float {
        return pi() * $this->radius ** 2;
    }
    
    public function perimeter(): float {
        return 2 * pi() * $this->radius;
    }
    
    public function getName(): string {
        return 'Круг';
    }
}