<?php
class Order{
    public string $id = '';
    public string $customer = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public int $created = 0;
    public array $items = [];

    public function __construct(string $customer = '', string $email = '', string $phone = '', string $address = '', string $id = '', int $created = 0){
        $this->id = $id;
        $this->customer = $customer;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->created = $created;
    }
}
