<?php
    include 'config.php';
    

    if(empty($_FILES['new_image']['name'])){
        $new_name = $_POST['old-image'];
    }
    else{
        $errors = array();

        $file_name = $_FILES['new_image']['name'];
        $file_size = $_FILES['new_image']['size'];
        $file_tmp = $_FILES['new_image']['tmp_name'];
        $file_type = $_FILES['new_image']['type'];
        $file_ext = strtolower(end(explode('.',$file_name)));
        $extensions = array("jpeg","jpg","png");

        if(in_array($file_ext,$extensions) === false){
            $errors[] = "This extension file not allowed, <br/> Plese choose a jpg,jpeg,png file.";
        }

        if($file_size > 2097152){
            $errors[] = "File size must be maximum 2MB";
        }

        $new_name = time(). "-".basename($file_name);
        $target = "upload/".$new_name ;

        if(empty($errors) == true){
            move_uploaded_file($file_tmp,$target);
               
            
        }else{
            print_r($errors);
            die();
        }
    }

    $post_id = $_POST['post_id'];
    $title = $_POST['post_title'];
    $description = $_POST['postdesc'];
    $category = $_POST['category'];

    $sql = " UPDATE post SET title = '{$title}',description = '{$description}',category = '{$category}',post_img = '{$new_name}'
    WHERE post_id = $post_id ;";

    if($_POST['old_category'] != $_POST["category"]){
        $sql .= "UPDATE category SET post = post - 1 WHERE category_id = {$_POST['old_category']};";
        $sql .= "UPDATE category SET post = post + 1 WHERE category_id = {$_POST["category"]}";
    }
    
    $result = mysqli_multi_query($conn,$sql) or die("unsuccessfull");

    if($result){
        header($path."/admin/post.php");
    }else{
    die("connection failed");
    }


?>