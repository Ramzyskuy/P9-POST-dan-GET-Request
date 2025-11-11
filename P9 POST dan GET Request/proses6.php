<!DOCTYPE html>
<html>
<head>
  <title>GET Link</title>
</head>
<body>
  <a href="jumlah.html?bil1=5&bil2=10">Klik untuk jumlahkan</a><br><br>

  <?php
    if (isset($_GET['bil1']) && isset($_GET['bil2'])) {
      $a = $_GET['bil1'];
      $b = $_GET['bil2'];
      $c = $a + $b;
      echo "Hasil penjumlahan dari link: $c";
    }
  ?>
</body>
</html>
