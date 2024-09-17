<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> @yield('title') </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <style>
    html {
        height: 100%;
    }
    body {
        background: url(imgs/bg.PNG) right bottom no-repeat;
        background-size: 50% auto;
    }
    ::-webkit-scrollbar {
        width: 10px;
    }
    ::-webkit-scrollbar-track {
        background: #f1f1f1; /* Дорожка полосы прокрутки */
    }
    ::-webkit-scrollbar-thumb {
        background: #981032; /* цвет ручки */
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #7F0D2A; /* цвет ручки при наведении */
    }
    </style>
</head>


<body style="background-color: #E6E6E4">
    <nav class="d-flex flex-wrap justify-content-between align-items-center py-2 border-top" style="background-color: #7787A0">
        <div class="container container-fluid">
            <a class="" style="color: #E6E6E4" href=""> @yield("nav_link") </a>
            <div class="top-0 end-0">
                <a class="" style="color: #E6E6E4" href=""> Danil </a>
                <a  style="color: #E6E6E4" href=""> Выйти </a>
            </div>
        </div>
    </nav>

    <div class="container px-4">
        <div class="row">
            @yield('content')
        </div>
    </div>

<footer class="fixed-bottom d-flex justify-content-center align-items-center py-2 border-top" style="background-color: #7787A0">
    <div class="container d-flex justify-content-center align-items-center">
        <p class="col-md-4 mb-0 text-center" style="color: #E6E6E4">© 2024</p>
        <a href="/" class="col-md-4 d-flex align-items-center justify-content-center mb-md-0 link-dark text-decoration-none">
            <img src="/imgs/logo.png" alt="" style="width: 40px;"> 
        </a>
    </div>
</footer>
</body>
</html>