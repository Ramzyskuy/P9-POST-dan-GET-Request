<html>
<head>
    <title>Contoh Proses Checkbox</title>
</head>
<body>
    <h1>Hobi yang Anda Pilih</h1>
    <?php
        // Cek apakah ada data yang dikirim dan apakah array 'hobi' ada
        if (isset($_POST['hobi'])) {
            $hobi_array = $_POST['hobi'];
            
            // Hitung jumlah pilihan
            $jumlah_pilihan = count($hobi_array);

            echo "<p>Anda memilih **$jumlah_pilihan** hobi, yaitu:</p>";
            echo "<ul>";
            
            // Loop melalui setiap elemen dalam array hobi
            foreach ($hobi_array as $hobi_item) {
                echo "<li>$hobi_item</li>";
            }
            
            echo "</ul>";

        } else {
            echo "<p>Anda tidak memilih hobi apapun.</p>";
        }
    ?>
    <p><a href="input_checkbox.html">Kembali ke form input</a></p>
</body>
</html>