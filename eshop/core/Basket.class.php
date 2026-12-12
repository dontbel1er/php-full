<?php
class Basket{
    const COOKIE_NAME = 'eshop';
    static private array $items = [];

    static function init(){
        if(isset($_COOKIE[self::COOKIE_NAME])){
            self::$items = self::read();
        } else {
            self::create();
        }
    }

    static function add(int $id, int $quantity = 1){
        if(isset(self::$items[$id])){
            self::$items[$id] += $quantity;
        } else {
            self::$items[$id] = $quantity;
        }
        self::save();
    }

    static function remove(int $id){
        unset(self::$items[$id]);
        self::save();
    }

    static function save(){
        setcookie(self::COOKIE_NAME, json_encode(self::$items), ['expires' => time() + 86400 * 30, 'path' => '/', 'samesite' => 'Lax']);
        $_COOKIE[self::COOKIE_NAME] = json_encode(self::$items);
    }

    static function create(){
        self::$items = ['order-id' => uniqid()];
        self::save();
    }

    static function read(): array{
        $data = json_decode($_COOKIE[self::COOKIE_NAME] ?? '', true);
        if(!is_array($data)){
            return ['order-id' => uniqid()];
        }
        return $data;
    }

    static function getItems(): array{
        return self::$items;
    }

    static function getOrderId(): string{
        return self::$items['order-id'] ?? '';
    }

    static function clear(){
        self::$items = ['order-id' => uniqid()];
        self::save();
    }

    static function count(): int{
        $count = 0;
        foreach(self::$items as $key => $val){
            if(is_int($key)){
                $count += $val;
            }
        }
        return $count;
    }

    static function total(array $books): float{
        $total = 0;
        foreach($books as $book){
            if(isset(self::$items[$book->id])){
                $total += $book->price * self::$items[$book->id];
            }
        }
        return $total;
    }
}
