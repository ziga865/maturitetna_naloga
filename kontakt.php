<?php
session_start();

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
    <link rel="stylesheet" href="kontakt.css">
     <link rel="stylesheet" href="home.css">

</head>
<body>
<header>
  <h1>
    <a href="home.php" 
       style="text-decoration: none; color: white; cursor: pointer;"> 
      <span style="color: black; font-weight: bold; transition: color 0.3s;">
        KERstocks!
      </span>
    </a>
</h1>
</header>

<nav>
  <a href="home.php">Home</a>
  <a href="zaloga.php">Zaloga</a>
  <a href="zgodovinaizposoj.php">Zgodovina izposoj</a>
  <a href="kontakt.php">Kontakt</a>
</nav>

<section id="contact">
  <h2 class="section-title">Kontakt</h2>
  <p style="text-align: center; max-width: 700px; margin: auto; color: #555;">
    Imate vprašanje ali potrebujete pomoč? Pišite nam preko obrazca ali nas kontaktirajte preko spodnjih podatkov.
  </p>

  <div class="contact-container">

    <form action="mailto:info@kerstocks.si" method="post" enctype="text/plain" class="contact-form">
      <label for="name">Ime:</label>
      <input type="text" id="name" name="name" required>

      <label for="email">E-pošta:</label>
      <input type="email" id="email" name="email" required>

      <label for="message">Sporočilo:</label>
      <textarea id="message" name="message" rows="5" required></textarea>

      <button type="submit">Pošlji</button>
    </form>

    <div class="contact-info">
      <h3>Naša lokacija</h3>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11039.161553352096!2d15.23895612447784!3d46.234512980060856!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4765710040a964b5%3A0x8aa97938406d3da8!2s%C5%A0olski%20center%20Celje!5e0!3m2!1ssl!2ssi!4v1744540118296!5m2!1ssl!2ssi" width="300" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

      <h3>Delovni čas</h3>
      <p>Pon - Pet: 8:00 - 16:00<br>Sob, Ned: zaprto</p>

      <h3>E-pošta in telefon</h3>
      <p>
        <a href="mailto:info@kerstocks.si">info@kerstocks.si</a><br>
        <a href="tel:+38640123456">+386 40 123 456</a>
      </p>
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