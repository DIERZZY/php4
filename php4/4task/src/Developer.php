<?php
namespace App;

class Developer extends Employee {
    private int $experienceYears;
    
    public function __construct(string $name, float $salary, int $experienceYears) {
        parent::__construct($name, $salary);
        $this->experienceYears = $experienceYears;
    }
    
    public function calculateBonus(): float {
        $bonus = $this->salary * 0.15 + 1000 * $this->experienceYears;
        if ($bonus < self::MIN_BONUS) {
            return self::MIN_BONUS;
        }
        return $bonus;
    }
}