<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar-custom{
            background: linear-gradient(135deg,#0d6efd,#0a58ca);
            color:white;
            padding:15px 0;
            margin-bottom:30px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
        }

        .card-custom{
            background:white;
            border-radius:15px;
            padding:25px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
        }

        .title{
            font-weight:700;
            color:#0d6efd;
        }

        .table thead{
            background:#0d6efd;
            color:white;
        }

        .btn{
            border-radius:10px;
        }

        .form-control{
            border-radius:10px;
        }

        .footer{
            text-align:center;
            margin-top:30px;
            color:#777;
        }
    </style>

</head>
<body>

<div class="navbar-custom">
    <div class="container">
        <h3 class="m-0">📦 Sistem Manajemen Produk</h3>
    </div>
</div>

<div class="container">
    @yield('content')
</div>

<div class="footer">
    <p>© 2026 CRUD Produk Laravel</p>
</div>

</body>
</html>