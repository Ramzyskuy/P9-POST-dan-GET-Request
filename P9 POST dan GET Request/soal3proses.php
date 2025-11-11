<html>
<head>
    <title>Contoh Proses GET</title>
</head>
<body>
    <h1>Hasil Pemrosesan Bilangan (GET)</h1>
    <?php
        // Ambil data dari form menggunakan $_GET
        // Karena method form adalah 'get', kita harus menggunakan $_GET
        $bil1 = $_GET['bil1']; // Mengambil nilai dari input bernama "bil1"
        $bil2 = $_GET['bil2']; // Mengambil nilai dari input bernama "bil2"

        // Lakukan operasi penjumlahan
        $hasil = $bil1 + $bil2;

        echo "<p>Bilangan 1 yang diambil dari URL: **$bil1**</p>";
        echo "<p>Bilangan 2 yang diambil dari URL: **$bil2**</p>";
        echo "<p>Hasil Penjumlahan: **$hasil**</p>";
    ?>
    <p><a href="input_get.html">Kembali ke form input</a></p>
</body>
</html>