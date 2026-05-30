<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NewsHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f7fb;
        }

        .hero{
            background:linear-gradient(
                135deg,
                #1e3c72,
                #2a5298
            );

            color:white;
            padding:100px 0;
        }

        .card-news{
            transition:0.3s;
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .card-news:hover{
            transform:translateY(-8px);
            box-shadow:0 10px 30px rgba(0,0,0,.2);
        }

        .navbar{
            background:white;
        }

        footer{
            background:#111827;
            color:white;
        }

    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm sticky-top">

<div class="container">

<a class="navbar-brand fw-bold" href="/beranda">

📰 NewsHub

</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link"
href="/beranda">

Beranda

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="/tentang">

Tentang

</a>

</li>

<li class="nav-item">

<a class="nav-link btn btn-primary text-white px-3"
href="/login">

Login

</a>

</li>

</ul>

</div>

</div>

</nav>

@yield('content')

<footer class="mt-5 p-4 text-center">

<h5>NewsHub</h5>

<p>
Selamat membaca!!
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>