<html>
<body>

<!-- WHILE -->
<h3>Contoh While Loop</h3>
<?php
$i = 1;
while ($i <= 5) {
    echo "Angka ke-$i <br>";
    $i++;
}
?>

<hr>

<!-- DO WHILE -->
<h3>Contoh Do While Loop</h3>
<?php
$i = 0;
do {
    $i++;
    echo "Angka $i <br>";
} while ($i < 5);
?>

<hr>

<!-- FOR -->
<h3>Contoh For Loop</h3>
<?php
for ($i = 1; $i <= 5; $i++) {
    echo "Hello World!<br>";
}
?>

<hr>

<!-- FOREACH -->
<h3>Contoh Foreach Loop</h3>
<?php
$arr = array("satu", "dua", "tiga");
foreach ($arr as $nilai) {
    echo "Nilai: $nilai <br>";
}
?>

</body>
</html>
