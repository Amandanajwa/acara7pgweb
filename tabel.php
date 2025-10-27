<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        table {
            border-collapse: collapse;
            width: 40%;
        }
        th, td {
            border: 1px solid black;
            padding: 6px 10px;
            text-align: center;
        }
        th {
            background-color: #ffffffff;
        }
        caption {
            caption-side: top;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<?php
// Array berisi nama-nama kecamatan
$kecamatan = array(
    "Gamping",
    "Godean",
    "Moyudan",
    "Minggir",
    "Seyegan",
    "Mlati",
    "Depok",
    "Berbah",
    "Prambanan",
    "Kalasan",
    "Ngemplak",
    "Ngaglik",
    "Sleman",
    "Tempel",
    "Turi",
    "Pakem",
    "Cangkringan"
);

// Menampilkan tabel
echo "<table>";
echo "<tr><th>Nomor</th><th>Kecamatan</th></tr>";

// Perulangan untuk menampilkan setiap data
for ($i = 0; $i < count($kecamatan); $i++) {
    echo "<tr>";
    echo "<td>".($i + 1)."</td>";
    echo "<td>".$kecamatan[$i]."</td>";
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>