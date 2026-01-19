<?php
include 'koneksi.php';

$hobi = isset($_GET['hobi']) ? $_GET['hobi'] : '';

$query = "
    SELECT hobi, COUNT(DISTINCT person_id) AS jumlah_person
    FROM hobi
";

if ($hobi != '') {
    $query .= " WHERE hobi LIKE '%" . mysqli_real_escape_string($conn, $hobi) . "%'";
}

$query .= " GROUP BY hobi ORDER BY jumlah_person DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hobi</title>
    <style>
        table { border-collapse: collapse; width: 350px; }
        th, td { border: 1px solid black; padding: 6px; }
    </style>
</head>
<body>

<h3>Laporan Hobi</h3>

<form method="GET">
    <input type="text" name="hobi" placeholder="search hobi" value="<?= $hobi ?>">
    <button type="submit">Cari</button>
</form>

<br>

<table>
    <tr>
        <th>Hobi</th>
        <th>Jumlah Person</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['hobi'] ?></td>
        <td><?= $row['jumlah_person'] ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
