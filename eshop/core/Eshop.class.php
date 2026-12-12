<?php
class Eshop{
    private static ?PDO $db = null;

    static function init(array $dbConfig){
        $dsn = 'mysql:host=' . $dbConfig['HOST'] . ';dbname=' . $dbConfig['NAME'] . ';charset=utf8mb4';
        self::$db = new PDO($dsn, $dbConfig['USER'], $dbConfig['PASS']);
        self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    static function addItemToCatalog(Book $book){
        $stmt = self::$db->prepare('CALL spAddItemToCatalog(:title, :author, :price, :pubyear)');
        $stmt->execute([
            ':title' => $book->title,
            ':author' => $book->author,
            ':price' => $book->price,
            ':pubyear' => $book->pubyear,
        ]);
    }

    static function getItemsFromCatalog(): IteratorIterator{
        $stmt = self::$db->query('CALL spGetCatalog()');
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $iterator = new IteratorIterator($stmt);
        $iterator->rewind();
        return $iterator;
    }

    static function addItemToBasket(int $id, int $quantity = 1){
        Basket::add($id, $quantity);
    }

    static function removeItemFromBasket(int $id){
        Basket::remove($id);
    }

    static function getItemsFromBasket(): array{
        $ids = array_keys(Basket::getItems());
        $ids = array_filter($ids, 'is_int');
        if(empty($ids)){
            return [];
        }
        $idsStr = implode(',', $ids);
        $stmt = self::$db->query('CALL spGetItemsForBasket(' . self::$db->quote($idsStr) . ')');
        $books = [];
        foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row){
            $books[] = new Book($row['title'], $row['author'], (float)$row['price'], (int)$row['pubyear'], (int)$row['id']);
        }
        return $books;
    }

    static function saveOrder(Order $order){
        $orderId = Basket::getOrderId();
        $stmt = self::$db->prepare('CALL spSaveOrder(:order_id, :customer, :email, :phone, :address)');
        $stmt->execute([
            ':order_id' => $orderId,
            ':customer' => $order->customer,
            ':email' => $order->email,
            ':phone' => $order->phone,
            ':address' => $order->address,
        ]);
        foreach(Basket::getItems() as $itemId => $quantity){
            if(is_int($itemId)){
                $stmt = self::$db->prepare('CALL spSaveOrderedItems(:order_id, :item_id, :quantity)');
                $stmt->execute([
                    ':order_id' => $orderId,
                    ':item_id' => $itemId,
                    ':quantity' => $quantity,
                ]);
            }
        }
        Basket::clear();
    }

    static function getOrders(): IteratorIterator{
        $stmt = self::$db->query('CALL spGetOrders()');
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $iterator = new IteratorIterator($stmt);
        $iterator->rewind();
        return $iterator;
    }

    static function getOrderedItems(string $orderId): array{
        $stmt = self::$db->prepare('CALL spGetOrderedItems(:order_id)');
        $stmt->execute([':order_id' => $orderId]);
        $items = [];
        foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row){
            $book = new Book($row['title'], $row['author'], (float)$row['price'], (int)$row['pubyear'], (int)$row['item_id']);
            $items[] = ['book' => $book, 'quantity' => (int)$row['quantity']];
        }
        return $items;
    }

    static function userAdd(User $user){
        $hash = self::createHash($user->password);
        $stmt = self::$db->prepare('CALL spSaveAdmin(:login, :password, :email)');
        $stmt->execute([
            ':login' => $user->login,
            ':password' => $hash,
            ':email' => $user->email,
        ]);
    }

    static function userCheck(User $user): bool{
        $stmt = self::$db->prepare('CALL spGetAdmin(:login)');
        $stmt->execute([':login' => $user->login]);
        return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
    }

    static function userGet(User $user): User{
        $stmt = self::$db->prepare('CALL spGetAdmin(:login)');
        $stmt->execute([':login' => $user->login]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if(!$row){
            throw new Exception('User not found');
        }
        $found = new User($row['login'], $row['password'], $row['email']);
        $found->id = (int)$row['id'];
        $found->created = (int)$row['created'];
        return $found;
    }

    static function createHash(string $password): string{
        return password_hash($password, PASSWORD_DEFAULT);
    }

    static function isAdmin(): bool{
        return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
    }

    static function logIn(User $user){
        $_SESSION['admin'] = true;
        $_SESSION['login'] = $user->login;
    }

    static function logOut(){
        unset($_SESSION['admin']);
        unset($_SESSION['login']);
        session_destroy();
    }
}
