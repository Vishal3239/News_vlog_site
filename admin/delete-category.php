<?php

    if($_SESSION["role"] == '0'){
        header("Location: ".$path."/admin/post.php");
    }
    include 'config.php';
    $category_id = $_GET['id'];
    
    $query = "DELETE FROM category WHERE category_id = $category_id ";
    $result = mysqli_query($conn,$query);

    header($path."/admin/category.php");
    mysqli_close($conn);
?>