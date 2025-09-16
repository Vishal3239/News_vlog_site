<?php

    if($_SESSION["role"] == '0'){
        header($path."/admin/post.php");
    }
    $user_id = $_GET['id'];
    include 'config.php';
    $query = "DELETE FROM user WHERE user_id = $user_id ";
    $result = mysqli_query($conn,$query);

    header($path."/admin/users.php");
    mysqli_close($conn);
?>