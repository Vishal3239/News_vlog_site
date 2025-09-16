<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>News</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="css/font-awesome.css">
    <!-- Custom stlylesheet -->
    <link rel="stylesheet" href="css/style.css?v=3">
    <link rel="stylesheet" href="css/login-signup.css?v=2">
    <link rel="stylesheet" href="css/media_Query1.css?v=1">
</head>
<body>
<!-- HEADER -->
<div id="header">
    
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- LOGO -->
            <div class=" col-md-offset-4 col-md-4" id="logo1">
                <a href="index.php" id="logo"><img src="images/news1.png"></a>
            </div>
            <!-- /LOGO -->
        </div>
    </div>
</div>
<div id="login-signup">
    <div><a href="admin/index.php">Login</a></div>
    <div><a href="signup.php">SignUp</a></div>
</div>
<!-- /HEADER -->
<!-- Menu Bar -->
<div id="menu-bar">
    <div class="container" >
        <div class="row" >
            <div class="col-md-12" >
                <?php
                    include 'config.php';
                    if(isset($_GET['cid'])){
                        $id = $_GET['cid'];
                    }
                    
                    $sql = "SELECT * FROM  category WHERE post > 0 ";
                    $result = mysqli_query($conn,$sql) or die("Queery feled");
                    if(mysqli_num_rows($result) >0){
                    $active = "";
                ?>
                <ul class='menu' >
                    <li> <div class="home"><a href="index.php"><i class="fa-solid fa-house"></i>Home</a></div></li>
                    <?php
                    
                        while($row = mysqli_fetch_assoc($result)){
                            if(isset($_GET['cid'])){
                                if($row['category_id'] == [$id]){
                                   $active = "background-color:#ff9800;color:white;";
                                }else{
                                    $active = "";
                                }
                            }
                            
                           echo "<li style='{$active}'><a href='category.php?cid={$row['category_id']}'>{$row['category_name']}</a></li>";
                        }  
                    ?>
                </ul>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<!-- /Menu Bar -->
