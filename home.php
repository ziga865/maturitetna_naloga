<?php
session_start();
$jeAdmin = isset($_SESSION['vloga']) && $_SESSION['vloga'] === 'admin';



if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="home.css">
</head>

<body>

<div class="logout-container">
  <form action="logout.php" method="post">
    <button type="submit" class="logout-button">Logout</button>
  </form>
</div>

<header>


  <h1> Dobrodošli v 
    <a href="home.php" 
       style="text-decoration: none; color: white; cursor: pointer;"> 
      <span style="color: black; font-weight: bold; transition: color 0.3s;">
        KERstocks!
      </span>
    </a>
  </h1>
  <p>Uradna spletna stran KER-a za izposojo tehnoloških pripomočkov!</p>

</div>
  
</header>

<nav>
  <a href="home.php">Home</a>
  <a href="zaloga.php">Zaloga</a>
  <a href="zgodovinaizposoj.php">Zgodovina izposoj</a>
  <a href="kontakt.php">Kontakt</a>
  <?php
  if (isset($_SESSION['vloga']) && $_SESSION['vloga'] === 'admin') {
      echo '<a href="upravljanje_uporabnikov.php">Uporabniki</a>';
  }
  ?>
</nav>



<section id="about">
  <h2 class="section-title">O nas</h2>
  <p>
  Naša spletna platforma je vaš zanesljiv partner za izposojo najnovejših tehnoloških pripomočkov in dodatkov. Odkrijte široko ponudbo izdelkov za najem – od pametnih ur, brezžičnih slušalk, prenosnih baterij do računalniške opreme in pametnih naprav za dom. 
  Povezujemo kakovost, inovacije in dostopne cene. Vsak izdelek je skrbno izbran, da vam ponudi najboljšo uporabniško izkušnjo in zanesljivost pri vsakodnevni uporabi – brez potrebe po nakupu.
  </p>
</section>

<section id="events">
  <h2 class="section-title">Nekaj naših izdelkov</h2>
  <div class="cards">
    <div class="card">
      <img src="Slike/slušalke.png" alt="Slušalke" style="width:100%; border-radius: 8px;">
      <h3>JBL Tune 510BT brezžične slušalke, črne</h3>
      <p>JBL Tune 510BT so brezžične naglavne slušalke, ki združujejo kakovosten zvok, dolgo življenjsko dobo baterije in udobje pri nošenju. Njihova črna barva jim daje eleganten in moderen videz.</p>
      </a>
    </div>

    <div class="card">
      <img src="Slike/tipkovnica.png" alt="Tipkovnica" style="width:100%; border-radius: 8px;">
      <h3>Brezžična mehanska tipkovnica Royal Kludge RKH81 RGB, Sky cyan stikalo
      </h3>
      <p>Royal Kludge RKH81 je kompaktna 75% mehanska tipkovnica z modernim dizajnom in impresivnimi funkcijami, idealna za igralce, programerje in pisarniško delo.</p>
    </div>

    <div class="card">
      <img src="Slike/miska.png" alt="Miška" style="width:100%; border-radius: 8px;">
      <h3>Xplore Brezžična miška XP1221</h3>
      <p>Xplore XP1221 je elegantna in zanesljiva brezžična miška, zasnovana za vsakodnevno uporabo doma, v pisarni ali na poti. Njena enostavna povezljivost in udobna oblika zagotavljata brezskrbno in produktivno delo.</p>
    </div>
  </div>

  
</section>


<section id="events">
  <h2 class="section-title">Zaposleni</h2>
  <div class="cards">
    <div class="card">
      <img src="Slike/2.png"  style="width:100%; border-radius: 8px;">
      <h3>Filip Rezar</h3>
      <p>Prodajalec
      </p>
      </a>
    </div>

    <div class="card">
      <img src="Slike/1.png" alt="Tipkovnica" style="width:100%; border-radius: 8px;">
      <h3>Ana Novak
      </h3>
      <p>Vodja</p>
      </a>
    </div>

    <div class="card">
      <img src="Slike/3.png" alt="Miška" style="width:100%; border-radius: 8px;">
      <h3>Tjan Jesenko</h3>
      <p>Prodajalec</p>
    </div>
  </div>

  
</section>
<footer class="site-footer">
  <div class="footer-content">
    <div class="footer-section about">
      <h3>KERstocks!</h3>
      <p>Tvoja prva izbira za izposojo tehnoloških pripomočkov v Šolskem centru Celje. Kjer inovacije srečajo dostopnost.</p>
    </div>
    <div class="footer-section links">
      <h4>Hitre povezave</h4>
      <ul>
        <li><a href="home.php">Domov</a></li>
        <li><a href="zaloga.php">Zaloga</a></li>
        <li><a href="zgodovinaizposoj.php">Zgodovina izposoj</a></li>
        <li><a href="kontakt.php">Kontakt</a></li>
      </ul>
    </div>
    <div class="footer-section contact">
      <h4>Kontakt</h4>
      <p>Email: <a href="mailto:info@kerstocks.si">info@kerstocks.si</a></p>
      <p>Telefon: +386 31 123 456</p>
    </div>
  </div>
  <div class="footer-bottom">
    &copy; 2025 KERstocks | Vse pravice pridržane.
  </div>
</footer>



</body>
</html>

