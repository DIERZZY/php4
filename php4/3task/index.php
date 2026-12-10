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

use App\Circle;
use App\Rectangle;
use App\Triangle;

//создаем фигуры
$shapes = [
    new Circle(5),
    new Rectangle(4, 6),
    new Triangle(3, 4, 5)
];

//выводим информацию о каждой фигуре
foreach ($shapes as $shape) {
    echo $shape->describe() . "\n";
}

//нельзя создать объект абстрактного класса
//new Shape(); - будет ошибка, потому что shape абстрактный