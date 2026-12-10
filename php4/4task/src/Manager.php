<?php
namespace App;

class Manager extends Employee {
    public function calculateBonus(): float {
        $bonus = $this->salary * 0.2;
        if ($bonus < self::MIN_BONUS) {
            return self::MIN_BONUS;
        }
        return $bonus;
    }
}