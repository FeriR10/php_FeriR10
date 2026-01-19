<?php
// Ambil step
$step = $_POST['step'] ?? 1;
$rows = $_POST['rows'] ?? 0;
$cols = $_POST['cols'] ?? 0;
$data = $_POST['data'] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Soal 1</title>
    <style>
        body { font-family: Arial; }
        .box { border:1px solid #000; padding:20px; width:350px; }
        input { margin:5px; }
    </style>
</head>
<body>

<?php if ($step == 1): ?>
    <!-- ================= TAMPILAN 1 ================= -->
    <div class="box">
        <form method="post">
            <input type="hidden" name="step" value="2">
            Inputkan Jumlah Baris :
            <input type="number" name="rows" required><br>
            Inputkan Jumlah Kolom :
            <input type="number" name="cols" required><br><br>
            <button type="submit">SUBMIT</button>
        </form>
    </div>

<?php elseif ($step == 2): ?>
    <!-- ================= TAMPILAN 2 ================= -->
    <div class="box">
        <form method="post">
            <input type="hidden" name="step" value="3">
            <input type="hidden" name="rows" value="<?= $rows ?>">
            <input type="hidden" name="cols" value="<?= $cols ?>">

            <?php
            for ($i = 1; $i <= $rows; $i++) {
                for ($j = 1; $j <= $cols; $j++) {
                    echo "$i.$j :
                    <input type='text' name='data[$i][$j]' required> ";
                }
                echo "<br>";
            }
            ?>
            <br>
            <button type="submit">SUBMIT</button>
        </form>
    </div>

<?php else: ?>
    <!-- ================= TAMPILAN 3 ================= -->
    <div class="box">
        <?php
        foreach ($data as $i => $row) {
            foreach ($row as $j => $value) {
                echo "<b>$i.$j</b> : $value<br>";
            }
        }
        ?>
    </div>
<?php endif; ?>

</body>
</html>
