
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Floral Student')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff5f8;
            color: #594653;
        }

        .navbar {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px #eacbd8;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            color: #d85b91;
        }

        .logo span {
            color: #a879b8;
        }

        .navbar a {
            text-decoration: none;
            color: #79596c;
            margin-left: 20px;
            font-weight: 600;
        }

        .navbar a:hover {
            color: #d85b91;
        }

        .hero {
            margin: 35px auto;
            width: 86%;
            padding: 40px;
            border-radius: 25px;
            background: linear-gradient(120deg, #f9c9dc, #e9d8f5);
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 32px;
            color: #75445f;
            margin-bottom: 12px;
        }

        .hero p {
            color: #805d72;
            line-height: 1.7;
        }

        .flower {
            position: absolute;
            right: 45px;
            top: 20px;
            font-size: 90px;
            opacity: .7;
        }

        .container {
            width: 86%;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 5px 20px #edd9e2;
            margin-bottom: 25px;
        }

        .card h2, .card h3 {
            color: #bd5c88;
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 18px;
            box-shadow: 0 4px 15px #edd9e2;
        }

        .stat-card p {
            color: #99788a;
            margin-bottom: 10px;
        }

        .stat-card h2 {
            color: #d85b91;
            font-size: 27px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 10px;
            background: #df75a3;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn:hover {
            background: #c95788;
        }

        .btn-purple {
            background: #a987c2;
        }

        .btn-red {
            background: #e77982;
        }

        .search {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #edd2df;
            border-radius: 10px;
            background: #fffafd;
            color: #594653;
            outline: none;
            margin-top: 8px;
            margin-bottom: 17px;
            font-family: inherit;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #df75a3;
            box-shadow: 0 0 5px #f2c5d9;
        }

        label {
            font-weight: 600;
            color: #79596c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
        }

        th {
            background: #f9e2ec;
            color: #a34e77;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #f4e5eb;
        }

        tr:hover td {
            background: #fff8fb;
        }

        .alert {
            background: #e8f7e9;
            color: #39824a;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error {
            color: #d94c68;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 12px;
        }

        .detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .detail-item {
            padding: 17px;
            background: #fff5f9;
            border-radius: 12px;
        }

        .detail-item small {
            color: #ad7891;
        }

        .detail-item p {
            margin-top: 7px;
            font-weight: 600;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #b17b96;
        }

        @media(max-width: 700px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .navbar a {
                margin: 0 7px;
                font-size: 13px;
            }

            .hero, .container {
                width: 92%;
            }

            .hero {
                padding: 25px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .flower {
                font-size: 50px;
                right: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .detail {
                grid-template-columns: 1fr;
            }

            .table-wrap {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="logo">🌸 Floral<span>Student</span></div>

    <div>
        <a href="/siswa">Beranda</a>
        <a href="/siswa/create">Tambah Siswa</a>
    </div>
</nav>

<div class="hero">
    <div class="flower">🌷</div>
    <h1>Welcome to Student Garden 🌸</h1>
    <p>
        Kelola informasi dan data siswa dengan mudah,
        rapi, dan nyaman dalam satu aplikasi.
    </p>
</div>

<div class="container">
    @yield('content')
</div>

<footer>
    🌸 Floral Student Management System
    <br>
    <small>Made with love for education © 2026</small>
</footer>

</body>
</html>
