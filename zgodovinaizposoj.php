<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: login.php");
    exit();
}


$userRole = strtolower($_SESSION['user_role']); 
$userId = $_SESSION['user_id'];

$host = "localhost";
$db = "SCCStock";
$user = "root";
$pass = "";


$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}


if (isset($_GET['return'])) {
    $izposojaId = $_GET['return'];
    $currentDateTime = date('Y-m-d H:i:s');
    
    $sqlUpdate = "UPDATE zgodovina_izposoj SET datum_vrnitve = ? WHERE id_izposoje = ?";
    $stmt = $conn->prepare($sqlUpdate);
    $stmt->bind_param("si", $currentDateTime, $izposojaId);
    
    if ($stmt->execute()) {
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Napaka pri vrnitvi naprave: " . $conn->error;
    }
}


if ($userRole === 'admin') {
    $sql = "SELECT z.*, u.ime_uporabnik, u.priimek_uporabnik, u.predmet,
                   zaloga.ime_naprave, zaloga.tip_naprave
            FROM zgodovina_izposoj z 
            JOIN uporabniki u ON z.id_uporabnik = u.id_uporabnik
            JOIN zaloga ON z.id_naprave = zaloga.id_naprave";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT z.*, u.ime_uporabnik, u.priimek_uporabnik, u.predmet,
                   zaloga.ime_naprave, zaloga.tip_naprave
            FROM zgodovina_izposoj z 
            JOIN uporabniki u ON z.id_uporabnik = u.id_uporabnik
            JOIN zaloga ON z.id_naprave = zaloga.id_naprave
            WHERE z.id_uporabnik = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
}

$stmt->execute();
$result = $stmt->get_result();

$izposoje = [];

while ($row = $result->fetch_assoc()) {

    if ($row['datum_vrnitve'] === null) {
        $now = new DateTime();
        $datumVracila = new DateTime($row['datum_izposoje']);
        $datumVracila->modify('+14 days');
        $diff = $now->diff($datumVracila);

        if ($diff->invert) {
            $row['dni_do_vrnitve'] = "0 (rok potekel)";
        } else {
            $row['dni_do_vrnitve'] = $diff->days . " dni, " . $diff->h . " ur";
        }
    } else {
        $row['dni_do_vrnitve'] = "Vrnjeno";
    }

    $izposoje[] = $row;
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="home.css">
     <link rel="stylesheet" href="zgodovinaizposoj.css">
     <script src="zgodovinaizposoj.js"></script>

    <title>Zgodovina izposoj</title>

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

    <div class="main-container">
        <div class="content">
        <table>
    <thead>
        <tr>
            <?php if ($userRole === 'admin'): ?>
              <th>Uporabnik</th>
              <th>Predmet</th>
          <?php endif; ?>
          <th>Ime naprave</th>
          <th>Tip naprave</th>
          <th>Izposojena količina</th>
          <th>Datum izposoje</th>
          <th>Status</th>
          <th>Datum vrnitve</th>
              <th>Akcije</th>
        
        </tr>
      </thead>
      <tbody>
        <?php if (empty($izposoje)): ?>
          <tr>
            <td colspan="<?= $userRole === 'admin' ? 8 : 7 ?>" class="empty-table">Ni izposoj v evidenci.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($izposoje as $row): ?>
            <tr>
              <?php if ($userRole === 'admin'): ?>
                  <td><?= htmlspecialchars($row['ime_uporabnik'] . ' ' . $row['priimek_uporabnik']) ?></td>
                  <td><?= htmlspecialchars($row['predmet']) ?></td>
              <?php endif; ?>
              <td><?= htmlspecialchars($row['ime_naprave']) ?></td>
              <td><?= htmlspecialchars($row['tip_naprave']) ?></td>
              <td><?= htmlspecialchars($row['izposojena_kolicina']) ?></td>
              <td><?= htmlspecialchars($row['datum_izposoje']) ?></td>
              <td class="<?= $row['datum_vrnitve'] ? 'returned' : '' ?>">
                  <?= $row['datum_vrnitve'] ? 'Vrnjeno' : 'V izposoji' ?>
              </td>
              <td><?= $row['datum_vrnitve'] ? htmlspecialchars($row['datum_vrnitve']) : '---' ?></td>
              <td>
         <?php if ($userRole === 'admin'): ?>
           <form action="admin_izbris_izposoje.php" method="POST" onsubmit="return confirm('Ali res želiš izbrisati to izposojo?');">
            <input type="hidden" name="id_izposoje" value="<?= $row['id_izposoje'] ?>">
            <button type="submit" class="delete-btn"> Izbriši</button>
          </form>
      <?php elseif (!$row['datum_vrnitve']): ?>
        <button class="return-btn" onclick="confirmReturn(<?= $row['id_izposoje'] ?>)">Vrni</button>
    <?php else: ?>
        <button class="return-btn" disabled>Vrnjeno</button>
    <?php endif; ?>
</td>
    
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
        </div>
    </div>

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

<script>
    function confirmReturn(izposojaId) {
        if (confirm('Ali ste prepričani, da želite vrniti to napravo?')) {
            window.location.href = "<?php echo $_SERVER['PHP_SELF']; ?>" + "?return=" + izposojaId;
        }
    }
</script>
</body>
</html>