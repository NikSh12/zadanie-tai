<!DOCTYPE html>
<html>
<head>
    <title>Game Shop</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav>
    <a href="/">Home</a>
    <a href="/products">Products</a>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>