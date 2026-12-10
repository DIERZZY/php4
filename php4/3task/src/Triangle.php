<?php
namespace App;

class Triangle extends Shape {
    private float $a;
    private float $b;
    private float $c;
    
    public function __construct(float $a, float $b, float $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }
    
    public function area(): float {
        //формула герона
        $p = ($this->a + $this->b + $this->c) / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }
    
    public function perimeter(): float {
        return $this->a + $this->b + $this->c;
    }
    
    public function getName(): string {
        return 'Треугольник';
    }
}