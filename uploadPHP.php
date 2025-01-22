<?php
include 'connect.php';
if ($_POST["submit"]) {
    $objectname=$_POST["fname"];
    $phone= $_POST["phone"];
    $email = $_POST["email"];
    $description = $_POST["description"];
    $fileName = $_FILES["imageUP"]["name"];
    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $allowedTypes = array("jpg", "jpeg", "png", "gif");
    $tempName = $_FILES["imageUP"]["tmp_name"];
    $targetPath = "Images/".$fileName;
    if(in_array($ext, $allowedTypes)){
        if(move_uploaded_file($tempName, $targetPath)){
            $query = "INSERT INTO uploads (nameUP, imageUP, contactUP, emailUP, descriptionUP) VALUES ('$objectname', '$fileName', '$phone', '$email', '$description')";
            if(mysqli_query($conn, $query)){
                header("Location: homepage.php");
            }else{
                echo "Something is wrong";
            }
        }else{
            echo "File is not uploaded";
        }
    }else{
        echo "Your files are not allowed";
    }
}
?>