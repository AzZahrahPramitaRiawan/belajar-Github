<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <style>
            body {
                background-color: #f5f5f5;
            }
            .card:hover{
                transform: scale(1.03);
                transition: 0.3;
            }
        </style>
</head>
<body> 
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark"> 
    <div class="container">
        <a class="navbar-brand" href="/"> 
            Toko Laptop 
        </a> 
        <div>
             <a href="/" class="btn btn-outline-light"> 
                Home
             </a>
             <a href="/produk" class="btn btn-outline-light">
                produk
             </a>
             <a href="/tentang" class="btn btn-outline-light"> 
                Tentang 
            </a> 
            <a href="/kontak" class="btn btn-outline-light"> 
                Kontak 
            </a>
         </div>
    </div>         
</nav> 
<div class="container mt-5">
    @yield('content')
</div>
</body>
</html>