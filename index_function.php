<html>
<body>

<?php

include 'vars.php';

// Menampilkan variabel sebelum dan sesudah include
echo "Sebelum include: Sebuah $buah $warna <br>"; // tidak tampil karena variabel belum didefinisikan di sini
echo "Setelah include: Sebuah $buah $warna <br><br>"; // tampil: Sebuah apel hijau
?>

<hr>

<!-- Bagian Function -->
<h3>Contoh Function di PHP</h3>
<?php
function tulisNama() {
    echo "Merapi<br>";
}

// Memanggil function
tulisNama();
?>
</body>
</html>
