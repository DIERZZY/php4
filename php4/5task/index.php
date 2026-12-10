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

use App\Book;
use App\Electronics;

//создаем каталог товаров
$catalog = [
    new Book('Война и мир', 800),
    new Book('Преступление и наказание', 650),
    new Electronics('Телефон', 25000, 5),
    new Electronics('Ноутбук', 75000, 10),
    new Book('Мастер и Маргарита', 700),
    new Electronics('Планшет', 35000, 7)
];

//выводим информацию о каждом товаре
$totalPrice = 0;
foreach ($catalog as $product) {
    echo $product->getInfo() . "\n";
    $totalPrice += $product->getFinalPrice();
}

echo "\nСумма конечных цен: " . round($totalPrice, 2) . " руб.\n";
echo "Общее число товаров: " . Book::getCount() . "\n";