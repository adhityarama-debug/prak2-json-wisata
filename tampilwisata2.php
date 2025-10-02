<?php
// Ambil data JSON dari GETWISATA.PHP
$url = "http://localhost/PRAK2/GETWISATA.PHP";
$json = file_get_contents($url);

// Decode JSON ke array
$data = json_decode($json, TRUE);

// Buat tabel HTML
echo "<h2>Data Wisata</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th>KOTA</th>
        <th>LANDMARK</th>
        <th>TARIF</th>
      </tr>";

if (!empty($data)) {
    foreach ($data as $wisata) {
        echo "<tr>";
        echo "<td>" . $wisata['kota'] . "</td>";
        echo "<td>" . $wisata['landmark'] . "</td>";
        echo "<td>" . $wisata['tarif'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>Tidak ada data</td></tr>";
}

echo "</table>";
?>
