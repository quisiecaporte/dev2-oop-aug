<?php
    require_once "../classes/Product.php";

    $product = new Product;

    $product->deleteProduct($_GET['product_id']);

// This is from github main branch
