<?php
    $news_id = $_POST['user_id'];
    $first_name = $_POST['f_name'];
    $last_name = $_POST['l_name'];
    $user_name = $_POST['username'];
    $role = $_POST['role'];

    include 'config.php';
    $sql = " UPDATE user SET first_name = '{$first_name}',last_name = '{$last_name}',username = '{$user_name}',role = '{$role}' WHERE user_id = $news_id "  or die("unsuccess");
    $result = mysqli_query($conn,$sql) or die("unsuccessfull");

    header($path."/admin/users.php");
    mysqli_close($conn);
?>