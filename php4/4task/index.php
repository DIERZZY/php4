<?php
spl_autoload_register(function(string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';
    
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

use App\Manager;
use App\Developer;

//создаем сотрудников
$employees = [
    new Manager('Иван', 80000),
    new Developer('Петр', 100000, 5),
    new Manager('Мария', 75000),
    new Developer('Анна', 90000, 3),
    new Developer('Олег', 85000, 2)
];

//выводим информацию и считаем сумму выплат
$totalPayment = 0;
foreach ($employees as $employee) {
    echo $employee->getInfo() . "\n";
    $totalPayment += $employee->salary + $employee->calculateBonus();
}

echo "\nОбщая сумма выплат: " . $totalPayment . " руб.\n";
echo "Количество сотрудников: " . Manager::getEmployeeCount() . "\n";