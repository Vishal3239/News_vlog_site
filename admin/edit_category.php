<?php
    include 'config.php';
    $id = $_POST['cat_id'];
    $category_name = $_POST['cat_name'];
    

    
    $sql = " UPDATE category SET category_name = '{$category_name}' WHERE category_id = $id "  or die("unsuccess");
    $result = mysqli_query($conn,$sql) or die("unsuccessfull");

    header($path."/admin/category.php");
    mysqli_close($conn);


?>