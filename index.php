<?php
//регистрируем автозагрузчик
spl_autoload_register(function(string $class): void {
    $path = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

//создаем пользователя
$user = new User('Иван', 'ivan@example.com');

//создаем товары
$product1 = new Product('Книга', 500);
$product2 = new Product('Ручка', 50);

//создаем заказ
$order = new Order($user, [$product1, $product2]);

//выводим информацию
echo $user->getInfo() . "\n";
echo 'Сумма заказа: ' . $order->getTotal() . ' руб.' . "\n";