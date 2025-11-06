<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Parkiran</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", sans-serif;
            background: #e8f1ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            width: 320px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.15);
        }

        h2 {
            margin-bottom: 8px;
            color: #004cc7;
            font-weight: 600;
        }

        p {
            color: #333;
            margin-bottom: 25px;
        }

        a {
            display: block;
            background: #004cc7;
            color: white;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
            font-size: 15px;
        }

        a:hover {
            background: #002f7a;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Sistem Parkiran</h2>
    <p>Silakan pilih menu:</p>

    <a href="register.php">➕ Registrasi Kendaraan</a>
    <a href="tampil.php">📋 Lihat Data Kendaraan</a>
</div>

</body>
</html>
