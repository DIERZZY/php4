<?php
//автозагрузчик для psr-4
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

use App\Models\Product;
use App\Services\PriceFormatter;

//создаем товар
$product = new Product('Книга', 1250.50);

//выводим информацию
echo $product->title . "\n";
echo PriceFormatter::format($product->price) . "\n";