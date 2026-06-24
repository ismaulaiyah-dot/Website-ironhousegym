<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Started - Iron House Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: url('background index.jpg') center/cover no-repeat;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: brightness(0.5);
        }

        /* ==== HEADER LOGO / BRAND ==== */
        .header {
            position: fixed;
            top: 18px;
            left: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #fcfaf6;
            letter-spacing: 1px;
        }

        /* ==== MAIN CONTENT ==== */
        .box {
            text-align: center;
            color: #fff;
        }

        .box p {
            margin-top: 18px;
            font-size: 18px;
        }

        .btn {
            margin-top: 25px;
            padding: 12px 28px;
            background: #f4b000;
            color: black;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            font-size: 18px;
            display: inline-block;
            transition: 0.25s;
        }

        .btn:hover {
            background: #fff;
        }
    </style>
</head>

<body>

<!-- ===== HEADER BRAND ===== -->
<div class="header">
    <img src="logo header.png" alt="Logo Iron House Gym">
    <h2>IRON HOUSE GYM</h2>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="box">
    <h1>REACH YOUR LIMITS<br>AND GET TO THE NEXT LEVEL</h1>
    <p>Ayo mulai perjalanan gym kamu sekarang!</p>
    <a href="register.php" class="btn">GET STARTED</a>
</div>

</body>
</html>