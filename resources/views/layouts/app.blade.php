<!DOCTYPE html>
<html style="height: 100%; min-height: 100vh; margin: 0;">
<head>
    @vite(['resources/css/app.css', 'resources/css/league-table.css', 'resources/js/app.js'])
    <title>@yield('title', 'My App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('css/layouts/layouts.css')}}">
</head>
<body style="background-color: #1a202c; color: white; height: 100%; min-height: 100vh; margin: 0; display: flex;
        flex-direction: column;">



<!-- Top Navbar -->
<nav class="navbar navbar-dark bg-dark mb-4" style="background-color: black !important; margin-bottom: 0 !important;">
    <div class="container-fluid position-relative d-flex align-items-center px-4">
        <a class="navbar-brand" href="{{ url('/') }}" >
            <img src="{{ asset('images/logo.jpg') }}"
                 alt="Logo"
                 style="height: 60px;">
        </a>
        <a class="navbar-brand position-absolute start-50 translate-middle-x m-0" href="{{ url('/') }}" style="color: rgb(212, 175, 55); font-size: xx-large">Medeko PB</a>

        <div id="navbarNav" class="ms-auto">
            <ul  style="display: flex; justify-content: center; margin-bottom: unset">
                <li style="margin-right: 5%; margin-top: 15%; list-style: none; display: flex; justify-content: center; align-items: center;">
                    <a href="https://www.youtube.com/@marekkingpong">
                    <svg  width="40" height="40" fill="red" viewBox="0 0 24 24">
                        <path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z"/>
                    </svg>
                    </a>
                </li>
                <li style="margin-right: 5%; margin-top: 15%; list-style: none; display: flex; justify-content: center; align-items: center;">
                    <a href="https://www.facebook.com/kingpongsk/?locale=sk_SK">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="40" height="40"
                         style="fill: #1877f2;"
                         class="bi bi-facebook"
                         viewBox="0 0 24 24">
                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
                    </svg>
                    </a>
                <li style = "list-style: none; margin-top: 15%; display: flex; justify-content: center; align-items: center;">
                    <a href="https://www.instagram.com/">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" style = "fill: #c13584" class="bi bi-instagram" viewBox="0 0 24 24">
                        <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
                    </svg>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<nav class="navbar navbar-dark bg-dark mb-4"
     style="background-color: #0a0a0a !important; display: flex; flex-direction: row; justify-content: flex-start; margin-bottom: 0 !important; white-space: nowrap;">

    <ul style="display: flex; flex-direction: row; justify-content: flex-start; list-style: none; margin-bottom: 0 !important;">
        <li class="nav-item" style="margin-right: 15%; color: rgb(212, 175, 55)">
            <a class="nav-link" href="{{ url('/') }}">Novinky</a>
        </li>

        <li class="nav-item dropdown" style="margin-right: 15%; color: rgb(212, 175, 55)">
            <a class="nav-link dropdown-toggle" href="#" id="bteamDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
                Medeko PB
            </a>

            <ul class="dropdown-menu" aria-labelledby="bteamDropdown" style="background-color: black">
                <li><a class="dropdown-item" href="{{ url('/klub_info') }}" style="color: rgb(212, 175, 55)">O klube</a></li>
                <li><a class="dropdown-item" href="{{ route('league.index', ['league' => 3]) }}" style="color: rgb(212, 175, 55)">3. liga</a></li>
                <li><a class="dropdown-item" href="{{ route('league.index', ['league' => 7]) }}" style="color: rgb(212, 175, 55)">7. liga</a></li>
                <li><a class="dropdown-item" href="{{ url('/zapasy') }}" style="color: rgb(212, 175, 55)">Zápasy</a></li>
                <li><a class="dropdown-item" href="{{ url('/miestnost') }}" style="color: rgb(212, 175, 55)">Hracia miestnosť</a></li>
            </ul>
        </li>
        <li class="nav-item dropdown" style="margin-right: 15%; color: rgb(212, 175, 55)">
            <a class="nav-link dropdown-toggle" href="#" id="ateamDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
                A tím
            </a>

            <ul class="dropdown-menu" aria-labelledby="ateamDropdown" style="background-color: black">
                <li><a class="dropdown-item" href="{{ url('/players?team=A') }}" style="color: rgb(212, 175, 55)">Súpiska</a></li>
                <li><a class="dropdown-item" href="{{ url('/') }}" style="color: rgb(212, 175, 55)">Úspešnosť</a></li>
            </ul>
        </li>
        <li class="nav-item dropdown" style="margin-right: 15%; color: rgb(212, 175, 55)">
            <a class="nav-link dropdown-toggle" href="#" id="bteamDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
                B tím
            </a>

            <ul class="dropdown-menu" aria-labelledby="bteamDropdown" style="background-color: black">
                <li><a class="dropdown-item" href="{{ url('/players?team=B') }}" style="color: rgb(212, 175, 55)">Súpiska</a></li>
                <li><a class="dropdown-item" href="{{ url('/') }}" style="color: rgb(212, 175, 55)">Úspešnosť</a></li>
            </ul>
        </li>
        <li class="nav-item dropdown" style="margin-right: 15%; color: rgb(212, 175, 55)">
            <a class="nav-link dropdown-toggle" href="#" id="bteamDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
                Medeko Open
            </a>

            <ul class="dropdown-menu" aria-labelledby="bteamDropdown" style="background-color: black">
                <li><a class="dropdown-item" href="{{ url('/') }}" style="color: rgb(212, 175, 55)">O turnaji</a></li>
                <li><a class="dropdown-item" href="{{ url('/') }}" style="color: rgb(212, 175, 55)">Sieň slávy</a></li>
                <li><a class="dropdown-item" href="{{ url('/') }}" style="color: rgb(212, 175, 55)">Medeko Open 2026</a></li>
                <li><a class="dropdown-item" href="{{ url('/') }}" style="color: rgb(212, 175, 55)">Predchádzajúce ročníky</a></li>
            </ul>
        </li>
        <li class="nav-item" style="margin-right: 15%; color: rgb(212, 175, 55)">
            <a class="nav-link" href="{{ url('/') }}">Média</a>
        </li>
        <li class="nav-item" style="margin-right: 15%; color: rgb(212, 175, 55)">
            <a class="nav-link" href="{{ url('/kontakt') }}">Kontakt</a>
        </li>
    </ul>
</nav>



<div class="container" style="flex: 1">
    @yield('content')
</div>

<footer class="bg-dark text-light py-4" style="background-color: #0a0a0a !important;">
    <div class="container">

        <div class="row">

            <!-- LEFT COLUMN -->
            <div class="col-6">
                <ul class="list-unstyled">

                    <li class="mb-2">
                        <a href="{{ route('players.index') }}"
                           style="color: rgb(212, 175, 55); text-decoration: none;">
                            Hráči
                        </a>
                    </li>

                    <li class="mb-1" style="color: rgb(212, 175, 55);">A tím</li>
                    <ul class="list-unstyled ms-3 mb-2">
                        <li><a href="#" style="color: rgb(212, 175, 55); text-decoration: none;">Súpiska</a></li>
                        <li><a href="#" style="color: rgb(212, 175, 55); text-decoration: none;">Zápasy</a></li>
                    </ul>

                    <li class="mb-1" style="color: rgb(212, 175, 55);">B tím</li>
                    <ul class="list-unstyled ms-3">
                        <li><a href="#" style="color: rgb(212, 175, 55); text-decoration: none;">Súpiska</a></li>
                        <li><a href="#" style="color: rgb(212, 175, 55); text-decoration: none;">Zápasy</a></li>
                    </ul>

                </ul>
            </div>

            <!-- RIGHT COLUMN (ICONS) -->
            <div class="col-6 d-flex flex-column align-items-end justify-content-start" style="gap: 20px;">

                <a href="https://www.youtube.com/@marekkingpong">
                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="48" height="48" viewBox="0 0 42 42">
                        <path fill="#455A64" d="M14.539 6h2.125l1.37 5.496h.133l1.308-5.493h2.147l-2.458 8.036V20h-2.112v-5.703L14.539 6zM21.525 11.923c0-.784.254-1.411.759-1.874.504-.466 1.182-.7 2.035-.7.778 0 1.413.245 1.908.737.495.488.743 1.121.743 1.894v5.235c0 .866-.242 1.548-.728 2.044C25.756 19.753 25.09 20 24.235 20c-.823 0-1.477-.259-1.974-.767-.493-.508-.738-1.194-.738-2.055v-5.256H21.525zM23.455 17.368c0 .275.066.494.205.646.132.15.322.226.571.226.255 0 .454-.077.604-.234.149-.151.226-.366.226-.638v-5.522c0-.22-.079-.399-.231-.536-.151-.135-.352-.205-.599-.205-.229 0-.417.07-.561.205-.143.137-.215.316-.215.536V17.368zM33.918 9.605V20h-1.875v-1.266c-.346.414-.705.728-1.081.941C30.59 19.89 30.227 20 29.876 20c-.435 0-.76-.149-.981-.452-.221-.3-.329-.751-.329-1.357V9.605h1.874v7.886c0 .236.04.41.12.519.075.104.207.162.38.162.141 0 .315-.071.522-.215.213-.141.406-.324.581-.544V9.605H33.918z"></path><path fill="#FFF" d="M38.799,26.439c0-2.342-1.94-4.24-4.329-4.24c-3.412-0.143-6.905-0.203-10.47-0.198c-3.563-0.005-7.056,0.056-10.47,0.198c-2.387,0-4.327,1.898-4.327,4.24C9.061,28.291,8.995,30.145,9,32.001c-0.005,1.853,0.06,3.707,0.204,5.561c0,2.345,1.938,4.243,4.326,4.243c3.414,0.14,6.907,0.2,10.47,0.195c3.564,0.008,7.058-0.056,10.47-0.195c2.389,0,4.329-1.898,4.329-4.243c0.142-1.854,0.209-3.708,0.201-5.561C39.008,30.145,38.941,28.291,38.799,26.439z"></path><g><path fill="#F44336" d="M33.851 30.346c-.219 0-.368.058-.458.18-.064.091-.145.299-.145.752v.774h1.193v-.774c0-.446-.083-.655-.151-.757C34.205 30.402 34.061 30.346 33.851 30.346zM26.865 30.386c-.086.042-.17.105-.258.193v5.876c.11.111.217.191.316.242.111.055.224.08.346.08.231 0 .303-.091.326-.123.057-.071.119-.219.119-.54v-5.005c0-.278-.053-.493-.152-.625C27.428 30.306 27.164 30.236 26.865 30.386z"></path><path fill="#F44336" d="M38.799,26.439c0-2.342-1.94-4.24-4.329-4.24c-3.412-0.143-6.905-0.203-10.47-0.198c-3.563-0.005-7.056,0.056-10.47,0.198c-2.387,0-4.327,1.898-4.327,4.24C9.061,28.291,8.995,30.145,9,32.001c-0.005,1.853,0.06,3.707,0.204,5.561c0,2.345,1.938,4.243,4.326,4.243c3.414,0.14,6.907,0.2,10.47,0.195c3.564,0.008,7.058-0.056,10.47-0.195c2.389,0,4.329-1.898,4.329-4.243c0.142-1.854,0.209-3.708,0.201-5.561C39.008,30.145,38.941,28.291,38.799,26.439z M15.701,38.382c0,0.111-0.092,0.204-0.206,0.204h-2.049c-0.114,0-0.206-0.093-0.206-0.204v-11.03h-1.914c-0.113,0-0.205-0.092-0.205-0.203v-1.904c0-0.112,0.092-0.204,0.205-0.204h6.291c0.114,0,0.206,0.092,0.206,0.204v1.904c0,0.111-0.091,0.203-0.206,0.203h-1.916V38.382z M22.995,38.382c0,0.111-0.092,0.204-0.206,0.204h-1.822c-0.114,0-0.206-0.093-0.206-0.204v-0.551c-0.243,0.233-0.486,0.418-0.738,0.56c-0.397,0.227-0.776,0.336-1.16,0.336c-0.488,0-0.864-0.176-1.117-0.517c-0.238-0.324-0.361-0.803-0.361-1.421v-8.1c0-0.112,0.092-0.204,0.207-0.204h1.821c0.114,0,0.206,0.092,0.206,0.204v7.428c0,0.244,0.044,0.343,0.072,0.382c0.013,0.017,0.05,0.067,0.205,0.067c0.052,0,0.172-0.022,0.389-0.169c0.176-0.115,0.334-0.259,0.473-0.425v-7.283c0-0.112,0.092-0.204,0.207-0.204h1.821c0.114,0,0.206,0.092,0.206,0.204v9.692H22.995z M30,36.373c0,0.736-0.159,1.31-0.473,1.708c-0.326,0.418-0.797,0.626-1.398,0.626c-0.383,0-0.733-0.077-1.046-0.233c-0.166-0.083-0.327-0.191-0.479-0.325v0.233c0,0.114-0.093,0.204-0.206,0.204h-1.837c-0.114,0-0.207-0.09-0.207-0.204v-13.14c0-0.112,0.092-0.203,0.207-0.203h1.837c0.113,0,0.206,0.091,0.206,0.203v3.717c0.15-0.136,0.31-0.25,0.474-0.343c0.309-0.17,0.625-0.256,0.941-0.256c0.641,0,1.143,0.238,1.484,0.706c0.328,0.45,0.495,1.101,0.495,1.933L30,36.373L30,36.373z M36.729,33.765c0,0.113-0.093,0.205-0.207,0.205h-3.273v1.621c0,0.592,0.082,0.845,0.148,0.951c0.053,0.088,0.152,0.199,0.438,0.199c0.23,0,0.388-0.055,0.469-0.164c0.037-0.058,0.139-0.28,0.139-0.988v-0.675c0-0.114,0.093-0.204,0.207-0.204h1.872c0.114,0,0.205,0.09,0.205,0.204v0.729c0,1.044-0.249,1.844-0.737,2.384c-0.49,0.543-1.23,0.82-2.198,0.82c-0.872,0-1.574-0.296-2.079-0.871c-0.5-0.571-0.755-1.354-0.755-2.333v-4.352c0-0.892,0.278-1.63,0.83-2.196c0.55-0.568,1.274-0.857,2.144-0.857c0.89,0,1.587,0.271,2.072,0.803c0.48,0.526,0.724,1.284,0.724,2.251v2.474H36.729z"></path></g>
                    </svg>
                </a>

                <a href="https://www.facebook.com/kingpongsk/?locale=sk_SK">
                    <svg width="40" height="40" x="0px" y="0px" viewBox="0 0 24 24" style="fill: #1877f2;">
                        <path d="M22.5 12c0-5.8-4.7-10.5-10.5-10.5S1.5 6.2 1.5 12c0 5.2 3.8 9.5 8.7 10.4v-7.3H7.7V12h2.5V9.8c0-2.5 1.5-3.9 3.7-3.9 1.1 0 2.3.2 2.3.2v2.5h-1.3c-1.3 0-1.8.8-1.8 1.7V12h3l-.5 3.1h-2.5v7.3c4.9-.9 8.7-5.1 8.7-10.4z"/>
                    </svg>
                </a>

                <a href="https://www.instagram.com/">
                    <svg width="40" height="40" x="0px" y="0px" viewBox="0 0 24 24" style="fill: #c13584;">
                        <path d="M7 2C4.2 2 2 4.2 2 7v10c0 2.8 2.2 5 5 5h10c2.8 0 5-2.2 5-5V7c0-2.8-2.2-5-5-5H7zm10 2c1.7 0 3 1.3 3 3v10c0 1.7-1.3 3-3 3H7c-1.7 0-3-1.3-3-3V7c0-1.7 1.3-3 3-3h10zm-5 3.5A5.5 5.5 0 1 0 17.5 13 5.5 5.5 0 0 0 12 7.5zm0 9A3.5 3.5 0 1 1 15.5 13 3.5 3.5 0 0 1 12 16.5zm5.8-10.9a1.3 1.3 0 1 1-1.3-1.3 1.3 1.3 0 0 1 1.3 1.3z"/>
                    </svg>
                </a>

            </div>

        </div>

    </div>
    <div
        style="display: flex; flex-direction: row; justify-content: center; font-size: small">©2025 KINGPONG.SK | Created by Daniel Lieskovský</div>
</footer>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
