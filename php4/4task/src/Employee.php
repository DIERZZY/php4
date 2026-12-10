<?php
namespace App;

abstract class Employee {
    protected string $name;
    protected float $salary;
    private static int $employeeCount = 0;
    public const MIN_BONUS = 500;
    
    public function __construct(string $name, float $salary) {
        $this->name = $name;
        $this->salary = $salary;
        self::$employeeCount++;
    }
    
    abstract public function calculateBonus(): float;
    
    public function getInfo(): string {
        return $this->name . ': оклад=' . $this->salary . 
               ', премия=' . $this->calculateBonus();
    }
    
    public static function getEmployeeCount(): int {
        return self::$employeeCount;
    }
}