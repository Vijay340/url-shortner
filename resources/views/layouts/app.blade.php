<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
       
    </head>

    <body>
        <header>
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    
                    <div
                        class="collapse navbar-collapse"
                        id="navbarSupportedContent"
                    >

                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Dashboard</a>
                        </li>
                    </ul>
                    @auth
                    <ul class="navbar-nav">
                        <li class="nav-item" style="text-align: right;">
                            <a class="nav-link" href="{{ route('users.logout') }}">logout</a>
                        </li>
                    </ul>
                    @endauth
                    @guest
                     <ul class="navbar-nav">
                            <li class="nav-item" style="text-align: right;">
                                <a class="nav-link" href="{{ route('users.login') }}">Login</a>
                            </li>
                        </ul>
                    @endguest
                    </div>
                </div>
            </nav>
        </header>
        <main>
            <div class="container">
                @yield('content')
            </div>
           
        </main>
        <footer>
            <footer class="bg-light text-center text-lg-start fixed-bottom">
                <div
                    class="text-center p-3"
                    style="background-color: rgba(0, 0, 0, 0.2)"
                >
                    © 2024 Copyright:
                    <a class="text-dark" href="#">URL Shortner</a>
                </div>
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
