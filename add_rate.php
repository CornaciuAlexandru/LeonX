<?php
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
   
    $rating = $_POST["rating"];

    $sql = "INSERT INTO rating (Rat) VALUES ('$rating')";
    if (mysqli_query($conn, $sql))
    {
        header("Location: about.php");
    }
    else
    {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
}
?>