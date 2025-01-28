<?php
session_start();
include("connect.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.0/css/bootstrap.min.css" integrity="sha384-SI27wrMjH3ZZ89r4o+fGIJtnzkAnFs3E4qz9DIYioCQ5l9Rd/7UAa8DHcaL8jkWt" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
    <link rel="website icon" type="png" href="Images/leonxlogo.png">
    <link rel="stylesheet" href="about.css">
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
    <div class="about">
        <h1>About Us</h1>
        <p>Site-ul nostru a fost realizat de o echipă formată din trei dezvoltatori dedicați, fiecare contribuind în mod unic la proiect: </p>
    </div>

<div class="container">
    <div class="box1">
        <h1>Stancu Alin Mihai – Dezvoltator Frontend și Șeful Echipei</h1>
        <p>Stancu Alin Mihai a coordonat designul și implementarea paginii de Home, contribuind semnificativ la crearea unei experiențe atractive și funcționale pentru utilizatori. De asemenea, a fost responsabil de dezvoltarea secțiunii de adăugare și vizualizare a anunțurilor, asigurându-se că acestea sunt intuitive și ușor de utilizat. În plus, Alin a conceput și structurat pagina About, pregătind cadrul pentru introducerea textului explicativ despre site. În calitate de șef al echipei, Stancu Alin Mihai a avut un rol esențial în coordonarea proiectului, asigurându-se că toate etapele de dezvoltare respectă standardele de calitate și că echipa colaborează eficient. Prin abordarea sa organizată și dedicarea față de proiect, Alin a contribuit la crearea unei platforme care răspunde nevoilor utilizatorilor și reflectă viziunea echipei.</p>
    </div>
    <div class="img-container">
        <img class="img1" src="Images/alin.jpg" alt="">
    </div>
</div>

<div class="container-middle">
    <div class="img1-container">
        <img class="img1" src="Images/Stefan.jpg" alt="">
    </div>
    <div class="box2">
        <h1>Calapod Ștefan – Dezvoltator Frontend și Dashboard</h1>
        <p>Calapod Ștefan s-a concentrat pe implementarea paginii de Dashboard, care le oferă utilizatorilor posibilitatea de a vizualiza statistici relevante despre activitatea site-ului nostru. De asemenea, Ștefan a creat designul paginii dedicate funcționalității de ștergere a anunțurilor, asigurându-se că aceasta este atât atractivă vizual, cât și intuitivă pentru utilizatori. Prin atenția sa la detalii și abordarea creativă, Calapod Ștefan a contribuit semnificativ la îmbunătățirea experienței utilizatorilor, fiind un membru esențial al echipei noastre. Dedicarea sa față de proiect și dorința de a livra o platformă bine structurată și ușor de utilizat au fost factori cheie în succesul implementărilor realizate.</p>
    </div>
</div>

<div class="container">
    <div class="box3">
        <h1>Și nu în ultimul rând, Cornaciu Alexandru – Dezvoltator Backend și Log In</h1>
        <p>Fără contribuția lui Cornaciu Alexandru, site-ul nostru nu ar fi putut funcționa corespunzător. Alexandru a avut un rol esențial în dezvoltarea și gestionarea bazei de date, fiind responsabil pentru crearea unei infrastructuri robuste și eficiente care stă la baza funcționalităților platformei. De asemenea, el a dezvoltat aproape întreaga parte de backend, cu excepția fișierelor JavaScript, asigurându-se că toate componentele funcționează armonios împreună. În plus, Alexandru a creat pagina de Log In, implementând o soluție sigură și eficientă de conectare pentru utilizatori. Prin expertiza și dedicarea sa, Cornaciu Alexandru a avut un impact major asupra proiectului, contribuind decisiv la transformarea viziunii echipei într-o platformă funcțională și de încredere.</p>
    </div>
    <div class="img-container">
        <img class="img1" src="Images/Alex.jpg" alt="">
    </div>
</div>

<div class="rating">

<form action="add_rate.php" method="post">

<div>
    <h3>LeonX App Rating:</h3>




     <div class="rateyo" id= "rating"
     data-rateyo-rating="4"
     data-rateyo-num-stars="5"
     data-rateyo-score="3">
     </div>

<span class='result'>0</span>
<input type="hidden" name="rating">

</div>

<input type="submit" name="add" class="submitabt"   > </div>

</form>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>

<script>


    $(function () {
        $(".rateyo").rateYo().on("rateyo.change", function (e, data) {
            var rating = data.rating;
            $(this).parent().find('.score').text('score :'+ $(this).attr('data-rateyo-score'));
            $(this).parent().find('.result').text('rating :'+ rating);
            $(this).parent().find('input[name=rating]').val(rating); //add rating value to input field
        });
    });

</script>

</div>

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
</main>



<footer>
        <div class="footer">
            <div class="footer-content">
                <h3>LeonX</h3>
                <p>Dezvoltarea s-a axat în principal pe partea de frontend, unde echipa a lucrat împreună pentru a oferi o interfață atractivă și funcțională. Alex s-a ocupat de partea de backend, asigurând conectivitatea și suportul tehnic necesar pentru funcționalitățile site-ului</p>
            </div>
            <div class="footer-content">
                <h3>Links</h3>
                <ul>
                    <li><a href="homepage.php">Homepage</a></li>
                    <li><a href="upload.php">Upload</a></li>
                    <li><a href="delete.php">Delete</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                </ul>
            </div>
            <div class="footer-content">
                <h3>Contact</h3>
                <ul>
                    <li>Email:leonx@gmail.com</li>
</footer>

<script src="about.js"></script>



</body>
</html>