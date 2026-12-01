
<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Maklumat Biodata</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #93c5fd);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 25px;
        }

        .container {
            background: white;
            width: 450px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 25px;
        }

        .info {
            background: #eff6ff;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 8px;
            color: #334155;
        }

        .label {
            font-weight: bold;
            color: #1e40af;
        }

        a {
            display: block;
            text-align: center;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-top: 25px;
            font-weight: bold;
        }

        a:hover {
            background: #1e40af;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>BIODATA PELAJAR</h2>

    <div class="info">
        <span class="label">Nama:</span>
        <?php echo htmlspecialchars($_SESSION['nama']); ?>
    </div>

    <div class="info">
        <span class="label">No. Kad Pengenalan:</span>
        <?php echo htmlspecialchars($_SESSION['ic']); ?>
    </div>

    <div class="info">
        <span class="label">Umur:</span>
        <?php echo htmlspecialchars($_SESSION['umur']); ?>
    </div>

    <div class="info">
        <span class="label">Jantina:</span>
        <?php echo htmlspecialchars($_SESSION['jantina']); ?>
    </div>

    <div class="info">
        <span class="label">Kursus:</span>
        <?php echo htmlspecialchars($_SESSION['kursus']); ?>
    </div>

    <div class="info">
        <span class="label">Alamat:</span>
        <?php echo htmlspecialchars($_SESSION['alamat']); ?>
    </div>

    <a href="index.php">Kembali ke Borang</a>

</div>

</body>
</html>
