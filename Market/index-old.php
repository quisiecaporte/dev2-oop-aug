<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruit OOP</title>
</head>
<body>
    <form action="" method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name">

        <br>

        <label for="price">Price:</label>
        <input type="number" name="price" id="price" step="any">

        <br>

        <button type="submit" name="btn_submit">Submit</button>
    </form>

    <?php
        require_once "Fruit.php";
    
        if(isset($_POST['btn_submit'])){
            $name   = $_POST['name']; // Apple
            $price  = $_POST['price']; // 3.25

            // INSTANCE OF A CLASS
            $fruit = new Fruit($name, $price); // using constructor

            // SET VALUES
            // Single Setters
            // $fruit->setName($name); // Apple
            // $fruit->setPrice($price); // 3.25

            // Multiple Setter
            // $fruit->setValues($name, $price);

            // GET AND DISPLAY VALUES
            echo "Name: " . $fruit->getName();
            echo "<br>";
            echo "Price: " . $fruit->getPrice();
        }
    ?>
</body>
</html>