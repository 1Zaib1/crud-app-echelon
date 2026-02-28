<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ÉCHELON')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Elegant minimalist style -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f6f1e7;
            font-family: "Georgia", "Times New Roman", serif;
            color: #2b2520;
        }

        .wrapper {
            width: 920px;
            margin: 60px auto;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 50px;
        }

        .brand {
            font-size: 22px;
            letter-spacing: 1px;
        }

        .nav-links a {
            margin-left: 20px;
            font-size: 14px;
            color: #6f665c;
            text-decoration: none;
        }

        .nav-links a:hover {
            color: #7a1f2b;
        }

        /* Content */
        .content {
            min-height: 60vh;
        }

        /* Floating compose button */
        .compose {
            position: fixed;
            bottom: 40px;
            right: 60px;
            font-size: 14px;
            letter-spacing: 0.05em;
            color: #4a3b32;
            text-decoration: none;
        }

        .compose:hover {
            color: #7a1f2b;
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="brand">ÉCHELON</div>

        <div class="nav-links">
            <a href="{{ route('posts.index') }}">Salon</a>
            <a href="{{ route('posts.create') }}">Compose</a>
             <a href="{{ route('account.show') }}">Account</a>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>
