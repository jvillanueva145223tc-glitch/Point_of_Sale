<?php
include "db_connect.php";

$sql = "SELECT products.name AS product_name, price, stock, categories.name AS category
        FROM products
        JOIN categories ON products.category_id = categories.id";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th></tr>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>" . $row['product_name'] . "</td>";
        echo "<td>" . $row['category'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>" . $row['stock'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}else{
    echo "No products found.";
}
?>