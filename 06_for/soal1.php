<!DOCTYPE html>
<html>
<head>
    <title>Perhitungan Saldo Akhir</title>
</head>
<body>

<h2>Hitung Saldo Akhir Tabungan</h2>

<form method="post">
    Saldo Awal : <input type="number" name="saldo" required><br><br>
    Jumlah Bulan (N) : <input type="number" name="bulan" required><br><br>
    <input type="submit" value="Hitung">
</form>

<?php
if ($_POST) {

    $saldo = $_POST['saldo'];
    $bulan = $_POST['bulan'];

    echo "<h3>Proses Perhitungan:</h3>";

    for ($i = 1; $i <= $bulan; $i++) {

        if ($saldo < 1100000) {
            $bunga = 0.03 * $saldo;
        } else {
            $bunga = 0.04 * $saldo;
        }

        $saldo = $saldo + $bunga;

        $saldo = $saldo - 9000;

        echo "Bulan $i : Saldo = Rp " . number_format($saldo, 0, ',', '.') . "<br>";
    }

    echo "<h2>Saldo akhir setelah $bulan bulan adalah: Rp " . number_format($saldo, 0, ',', '.') . "</h2>";
}
?>

</body>
</html>
