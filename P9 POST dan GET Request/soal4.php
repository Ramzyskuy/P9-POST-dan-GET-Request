<html>
<head>
    <title>Contoh Request Checkbox (POST)</title>
</head>
<body>
    <h1>Pilih Hobi Anda</h1>
    <form method="post" action="proses3.php">
        <p>Hobi Anda (Boleh pilih lebih dari satu):</p>
        
        <input type="checkbox" name="hobi[]" value="Membaca" /> Membaca<br />
        <input type="checkbox" name="hobi[]" value="Olahraga" /> Olahraga<br />
        <input type="checkbox" name="hobi[]" value="Coding" /> Coding<br />
        <input type="checkbox" name="hobi[]" value="Travelling" /> Travelling<br />
        <input type="checkbox" name="hobi[]" value="Memasak" /> Memasak<br />

        <input type="submit" name="submit" value="Submit" />
    </form>
</body>
</html>