<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Biodata Pelajar</title>
    <style>
        * {
            box-sizing: border-box;
        }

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
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            color: #334155;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
        }

        .gender {
            margin-top: 8px;
            color: #475569;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        input[type="submit"],
        input[type="reset"] {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"] {
            background: #2563eb;
            color: white;
        }

        input[type="reset"] {
            background: #e2e8f0;
            color: #334155;
        }

        input[type="submit"]:hover {
            background: #1e40af;
        }

        input[type="reset"]:hover {
            background: #cbd5e1;
        }
    </style>
</head>

<body>
    <div class="container">

        <h2>BIODATA PELAJAR</h2>
        <p>Sila lengkapkan maklumat diri anda</p>

        <form action="proses.php" method="POST">

            <label>Nama Penuh</label>
            <input type="text" name="nama" required>

            <label>No. Kad Pengenalan</label>
            <input type="text" name="ic" required>

            <label>Umur</label>
            <input type="number" name="umur" required>

            <label>Jantina</label>
            <div class="gender">
                <input type="radio" name="jantina" value="Lelaki" required> Lelaki
                <input type="radio" name="jantina" value="Perempuan"> Perempuan
            </div>

            <label>Kursus</label>
            <input type="text" name="kursus" required>

            <label>Alamat</label>
            <textarea name="alamat" rows="3" required></textarea>

            <div class="buttons">
                <input type="submit" value="Hantar">
                <input type="reset" value="Reset">
            </div>

        </form>

    </div>
</body>

</html>