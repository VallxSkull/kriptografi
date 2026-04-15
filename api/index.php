<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator FPB Euclidean</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1F6F5F, #2FA084);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        h1 {
            text-align: center;
            color: #1F6F5F;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            color: #1F6F5F;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        input:focus {
            border-color: #2FA084;
            outline: none;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #2FA084;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #1F6F5F;
        }
        .reset-btn {
            background: #666;
            margin-top: 8px;
        }
        .reset-btn:hover {
            background: #444;
        }
        .hasil {
            margin-top: 25px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            border-left: 6px solid #2FA084;
        }
        .proses {
            margin-top: 15px;
            font-size: 15px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
        }
        .history {
            margin-top: 30px;
            padding: 15px;
            background: #f0f7f4;
            border-radius: 12px;
        }
        .creator {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .relatif { color: #2FA084; font-weight: bold; }
        .tidak { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h1>Kalkulator FPB Euclidean</h1>

    <form method="POST">
        <div class="form-group">
            <label>Angka 1 (A)</label>
            <input type="number" name="a" min="1" 
                   value="<?= htmlspecialchars($_POST['a'] ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <label>Angka 2 (B)</label>
            <input type="number" name="b" min="1" 
                   value="<?= htmlspecialchars($_POST['b'] ?? '') ?>" required>
        </div>

        <button type="submit" name="hitung" value="1">Hitung FPB</button>
        <button type="submit" name="reset" value="1" class="reset-btn">Reset Riwayat</button>
    </form>

    <?php
    function fpb($m, $n, &$langkah) {
        $langkah = [];
        while ($n != 0) {
            $kali = intdiv($m, $n);
            $sisa = $m % $n;
            $langkah[] = "$m = $kali × $n + $sisa";
            $m = $n;
            $n = $sisa;
        }
        return $m;
    }

    // Proses perhitungan FPB
    if (isset($_POST['hitung'])) {
        $a = abs((int)($_POST['a'] ?? 0));
        $b = abs((int)($_POST['b'] ?? 0));

        if ($a > 0 && $b > 0) {
            $langkah = [];
            $hasil = fpb($a, $b, $langkah);

            // Simpan ke riwayat
            if (!isset($_SESSION['history'])) {
                $_SESSION['history'] = [];
            }
            $_SESSION['history'][] = [
                'a' => $a,
                'b' => $b,
                'fpb' => $hasil,
                'waktu' => date('H:i:s')
            ];

            // Batasi riwayat maksimal 8 item
            if (count($_SESSION['history']) > 8) {
                array_shift($_SESSION['history']);
            }

            echo "<div class='hasil'>";
            echo "<h3>Hasil Perhitungan</h3>";
            echo "FPB dari <b>$a</b> dan <b>$b</b> adalah: <b>$hasil</b><br><br>";

            echo "<div class='proses'><b>Proses Euclidean Algorithm:</b><br>";
            foreach ($langkah as $step) {
                echo "$step<br>";
            }
            echo "</div><br>";

            if ($hasil == 1) {
                echo "<span class='relatif'> RELATIF PRIMA</span>";
            } else {
                echo "<span class='tidak'> TIDAK RELATIF PRIMA</span>";
            }
            echo "</div>";
        }
    }

    // Reset Riwayat
    if (isset($_POST['reset'])) {
        unset($_SESSION['history']);
    }
    ?>

    <!-- Riwayat Perhitungan -->
    <?php if (!empty($_SESSION['history'])): ?>
    <div class="history">
        <h3>Riwayat Perhitungan</h3>
        <ul>
            <?php foreach (array_reverse($_SESSION['history']) as $item): ?>
                <li>
                    <?= $item['a'] ?> dan <?= $item['b'] ?> 
                    → FPB: <b><?= $item['fpb'] ?></b> 
                    <small>(<?= $item['waktu'] ?>)</small>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="creator">
        <p><strong>Creator :</strong> Rivaldi (231220056)</p>
        <p>Kalkulator FPB Euclidean Algorithm</p>
        <p>Dibuat untuk memenuhi tugas Kriptografi</p>
    </div>
</div>

</body>
</html>
