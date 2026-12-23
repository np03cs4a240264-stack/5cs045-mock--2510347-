```php
<?php

require_once "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $SnacksName = $_POST['SnacksName'];
    $price = $_POST['price'];

    $stmt = $conn->prepare(
        "INSERT INTO Snacks (SnacksName, price) VALUES (?, ?)"
    );

    $stmt->execute([$SnacksName, $price]);

    header("Location: index.php");
    exit;

}

?>
```php