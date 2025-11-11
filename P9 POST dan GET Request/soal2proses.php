<html>
<head>
    <title>Contoh Proses POST</title>
</head>
<body>
    <h1>Hasil Pemrosesan Bilangan</h1>
    <?php
        // Ambil data dari form menggunakan $_POST
        $bil1 = $_POST['bil1']; // Mengambil nilai dari input bernama "bil1"
        $bil2 = $_POST['bil2']; // Mengambil nilai dari input bernama "bil2"

        // Lakukan operasi penjumlahan
        $hasil = $bil1 + $bil2;

        echo "<p>Bilangan 1 yang diinput: **$bil1**</p>";
        echo "<p>Bilangan 2 yang diinput: **$bil2**</p>";
        echo "<p>Hasil Penjumlahan: **$hasil**</p>";
    ?>
    <p><a href="input.html">Kembali ke form input</a></p>
</body>
</html>