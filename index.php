<?php
header('Content-Type: text/html; charset=utf-8');
include_once __DIR__ . '/azlina/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sistem Pakar Penyakit Kejiwaan</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>

<body>
    <h1>Sistem Pakar Penyakit Kejiwaan</h1>
    <h2>Diagnosa Penyakit Kejiwaan</h2>
    <form method="POST" action="proses/diagnosa.php">
        <?php
        $query = mysqli_query($con, "SELECT * FROM gejala");
        while ($data = mysqli_fetch_assoc($query)) {
            $id = htmlspecialchars($data['id_gejala']);
            $nama = htmlspecialchars($data['nama_gejala']);
            $deskripsi = nl2br(htmlspecialchars($data['deskripsi']));
            echo '<div class="gejala-item">';
            echo "<input type='checkbox' id='gejala_$id' name='gejala[]' value='$id'>";
            echo '<div>';
            echo "<label for='gejala_$id' class='gejala-nama'>$nama</label>";
            echo "<div class='gejala-deskripsi'>$deskripsi</div>";
            echo '</div>';
            echo '</div>';
        }
        ?>
        <br />
        <input type="submit" value="Diagnosa" />
    </form>
</body>

</html>