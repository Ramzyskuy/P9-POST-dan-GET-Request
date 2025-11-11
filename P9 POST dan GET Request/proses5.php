<html>
<head>
  <title>GET Proses 5</title>
</head>
<body>
  <form method="get" action="">
    Bilangan 1 : <input type="text" name="bil1"><br>
    Bilangan 2 : <input type="text" name="bil2"><br>
    <input type="submit" value="Jumlahkan">
  </form>

  <?php
    if (isset($_GET['bil1']) && isset($_GET['bil2'])) {
      $a = $_GET['bil1'];
      $b = $_GET['bil2'];
      $c = $a + $b;
      echo "Hasil penjumlahan: $c";
    }
  ?>
</body>
</html>
