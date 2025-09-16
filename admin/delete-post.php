<?php
    include 'config.php';
    
    $post_id = $_GET['id'];
    $cat_id = $_GET['catid'];

    $sql = "SELECT * FROM post WHERE post_id = {$post_id} ";
    $result1 = mysqli_query($conn, $sql) or die("queery failed");
    $row = mysqli_fetch_assoc($result1);

    unlink("admin/upload/".$row['post_img']);
    
    $query = "DELETE FROM post WHERE post_id = $post_id; ";
    $query .= "UPDATE category SET post = post-1 WHERE category_id = $cat_id";
    $result = mysqli_multi_query($conn,$query);

    if($result){
        header($path."/admin/post.php");
    }else{
        echo "Query Faield";
    }
    
?>