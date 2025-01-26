<?php   
 include 'connect.php';  
 /*
 if (isset($_GET['nameUP'])) {  
      $name = $_GET['nameUP'];  
      $query = "DELETE FROM `uploads` WHERE nameUP = '$name'";  
      $run = mysqli_query($conn,$query);  
      if ($run) {  
        if(isset($_POST['signIn'])){
            $email=$_POST['email'];
            $password=$_POST['password'];
            $password=md5($password) ;
            
            $sql="SELECT * FROM users WHERE email='$email' and password='$password'";
            $result=$conn->query($sql);
            if($result->num_rows>0){
            echo "<p>S-a sters</p>";
             header("Location: homepage.php");
             
            }
            else{
             header("Location: index.php");
             echo "Not Found, Incorrect Email or Password";
            }
         
         }  
      }else{  
           echo "Error: ".mysqli_error($conn);  
      }  
 } 
 

?>
*/
/*
$nameUP=$_POST['fname'];
// Prepare the DELETE SQL query
$sql = "DELETE FROM uploads WHERE nameUP = '$nameUP'";

// Prepare statement
$stmt = $conn->prepare($sql);

// Bind parameters
$stmt->bind_param("s", $nameUP);

// Execute the statement
if ($stmt->execute()) {
    echo "Record deleted successfully";
} else {
    echo "Error deleting record: " . $stmt->error;
}

// Close the statement and connection

?>
*/
if(isset($_POST['deletebutton']))
{
    session_start();
  
  
           
            /*
            $password1=$_SESSION['password'];
            $email2=$_POST['email2'];
            $password2=$_POST['password2'];
            header("Location: deletecode.php");
            echo $email;
            echo $password1;
            echo $email2;
            echo $password2;
            if($email == $email2 ){

*/
                $name = $_POST['fname'];
                $query = "DELETE FROM uploads WHERE nameUP='$name' ";
            $query_run = mysqli_query($conn, $query);
                if($query_run)
                {
                   
                    header("Location: homepage.php");
                }
                else
                {
                   
                    #header("Location: index.php");
                    
                }
            /*}
            else
            header("Location: deletecode.php");
        */
             
            
           
    

            
}

?>