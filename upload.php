<?php
session_start();
include("connect.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload</title>
    <link rel="website icon" type="png" href="Images/leonxlogo.png">
    <link rel="stylesheet" href="upload.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward" />
    
</head>
<body>
  

    <header>
  
        <div class="headerbox">
            <a href="homepage.php">
        <img class="logo-img" src="Images/leonxlogo.png" alt="">
</a>
<?php 
       if(isset($_SESSION['email'])){
        $email=$_SESSION['email'];
        $query=mysqli_query($conn, "SELECT users.* FROM `users` WHERE users.email='$email'");
        while($row=mysqli_fetch_array($query)){
            echo "<p class='logtext' >Logged as ",$row['firstName'].' '.$row['lastName']."</p>";
        }
       }
       ?>
        
        <a class="abt" href="about.php">ABOUT</a>
        <!-- Button that triggers the pop-up -->
        <button id="popupButton" class="popup-trigger">Profile</button>
        <div class="toggle-switch">
            <label class="switch-label">
              <input type="checkbox" id="theme-switch" class="checkbox">
              <span class="slider"></span>
            </label>
          </div>  
    </div>

     <!-- Pop-up container -->
     <div id="popupMenu" class="popup hidden">
        <a href="homepage.php" class="popup-link">Homepage</a>
        <a href="upload.php" class="popup-link">Upload</a>
        <a href="delete.php" class="popup-link">Delete</a>
       
    </div>
</header>

<main>
    <div class="upload-box">
        <form action="uploadPHP.php" method="post" enctype="multipart/form-data">
            <label for="fname">Object name:</label><br>
            <input type="text" id="fname" name="fname" value=""><br>
            <label for="files">Select files:</label>
            <label class="file-input-container" for="files">
                Click to select files
            </label>
            <input type="file" id="files" name="imageUP">
            <div id="file-name-display" class="file-name"></div>
            <label for="phone">Enter a phone number:</label><br>
            <input type="tel" id="phone" name="phone" placeholder=""><br><br>
            <label for="email">Enter your email:</label><br>
            <input type="email" id="email" name="email"><br><br>
            <label for="description">Object description:</label><br>
            <textarea id="description" name="description" rows="4" cols="50" placeholder="Max 255 characters"></textarea><br><br>
            <input type="submit" value="submit" name="submit">
          </form>

    </div>
</main>

<!--Aici avem patratele din background -->

<div class="box">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    <div></div>
  </div>


<!-- Aici avem wave-urile de jos -->
 
<div class="bot-wave">
    <svg class="bot-svg" width="1080" height="442.5" viewBox="0 0 1440 590" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <!-- Updated gradient using CSS variables -->
        <linearGradient id="gradient" x1="0%" y1="50%" x2="100%" y2="50%">
          <stop offset="5%" style="stop-color: var(--color1);"></stop>
          <stop offset="95%" style="stop-color: var(--color2);"></stop>
        </linearGradient>
        <linearGradient id="gradient2" x1="0%" y1="50%" x2="100%" y2="50%">
          <stop offset="5%" style="stop-color: var(--color2);"></stop>
          <stop offset="95%" style="stop-color: var(--color3);"></stop>
        </linearGradient>
        <linearGradient id="gradient3" x1="0%" y1="50%" x2="100%" y2="50%">
          <stop offset="5%" style="stop-color: var(--color3);"></stop>
          <stop offset="95%" style="stop-color: var(--color1);"></stop>
        </linearGradient>
      </defs>
      <path d="M 0,600 L 0,112 C 47.136597938144334,103.9645618556701 94.27319587628867,95.92912371134021 164,106 C 233.72680412371133,116.07087628865979 326.0438144329897,144.24806701030928 387,173 C 447.9561855670103,201.75193298969072 477.5515463917526,231.07860824742272 528,271 C 578.4484536082474,310.9213917525773 649.75,361.43750000000006 723,383 C 796.25,404.56249999999994 871.4484536082473,397.1713917525773 927,421 C 982.5515463917527,444.8286082474227 1018.4561855670104,499.8769329896908 1066,530 C 1113.5438144329896,560.1230670103092 1172.7268041237112,565.3208762886599 1237,579 C 1301.2731958762888,592.6791237113401 1370.6365979381444,614.8395618556701 1440,637 L 1440,600 L 0,600 Z" 
      stroke="none" fill="url(#gradient)" fill-opacity="0.4"></path>
      <path d="M 0,600 L 0,262 C 52.40353460972018,248.91430412371133 104.80706921944036,235.82860824742266 171,259 C 237.19293078055964,282.17139175257734 317.1752577319587,341.59987113402065 386,352 C 454.8247422680413,362.40012886597935 512.4918998527247,323.77190721649487 562,358 C 611.5081001472753,392.22809278350513 652.8571428571429,499.3124999999999 708,535 C 763.1428571428571,570.6875000000001 832.0795287187041,534.9780927835052 900,538 C 967.9204712812959,541.0219072164948 1034.8247422680413,582.7751288659792 1091,608 C 1147.1752577319587,633.2248711340208 1192.621502209131,641.9213917525774 1249,669 C 1305.378497790869,696.0786082474226 1372.6892488954345,741.5393041237113 1440,787 L 1440,600 L 0,600 Z" 
      stroke="none" fill="url(#gradient2)" fill-opacity="0.53"></path>
      <path d="M 0,600 L 0,412 C 49.90905743740798,403.9989874815906 99.81811487481596,395.99797496318115 152,407 C 204.18188512518404,418.00202503681885 258.63659793814423,448.007087628866 326,489 C 393.36340206185577,529.992912371134 473.6354933726069,581.973674521355 544,598 C 614.3645066273931,614.026325478645 674.8214285714286,594.0982142857143 724,620 C 773.1785714285714,645.9017857142857 811.078792341679,717.6334683357879 877,742 C 942.921207658321,766.3665316642121 1036.8634020618556,743.367912371134 1098,772 C 1159.1365979381444,800.632087628866 1187.4675994108984,880.894882179676 1239,917 C 1290.5324005891016,953.105117820324 1365.2662002945508,945.052558910162 1440,937 L 1440,600 L 0,600 Z" 
      stroke="none" fill="url(#gradient3)" fill-opacity="1"></path>
    </svg>
  </div>
  
    

    <script src="upload.js"></script>
</body>
</html>