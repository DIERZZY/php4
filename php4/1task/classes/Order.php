<?php
class Order {
    private User $user;
    private array $products;
    
    public function __construct(User $user, array $products) {
        $this->user = $user;
        $this->products = $products;
    }
    
    public function getTotal(): float {
        $sum = 0;
        foreach ($this->products as $product) {
            $sum += $product->price;
        }
        return $sum;
    }
}