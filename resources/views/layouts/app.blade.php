<!DOCTYPE html>
<html>
<head>
    <title>CRUD Productos</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f0f2f5;
        }

        nav {
            background: #111827;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #22c55e;
        }

        .logo {
            margin-top: 10px;
        }

        .container {
            width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            margin-top: 20px;
            border-radius: 12px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            background: #22c55e;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #16a34a;
        }

        .card {
            border: 1px solid #eee;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            background: #fafafa;
        }
    </style>
</head>
<body>

<nav>
    <a href="/productos">Inicio</a>
    <a href="/productos/create">Registrar</a>

    <div style="text-align:center; margin-top:10px;">
        <img src="{{ asset('img/gato.png') }}" width="100">
    </div>
</nav>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>