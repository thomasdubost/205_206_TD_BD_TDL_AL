{{-- resources/views/layouts/app.blade.php --}}
@vite('resources/js/app.js')
@vite('resources/css/app.css')
@vite('resources/js/script.js')

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'UAFLMV')</title>
    @yield('head')
</head>
<body>
<header class="site-header" id="site-header">
    <div class="header-inner">
        <a href="/" class="header-logo" aria-label="Accueil">
            <img class="ufmv-logo" style="height: 60px" src="{{asset("images/UFMV_logo_transparent.png")}}" alt="Logo"/>
        </a>
        <label class="switch ">
            <input type="checkbox" id="theme-toggle">
            <span class="slider round">
                <span class="switch-icon"></span>
            </span>
        </label>
        <!-- Navigation principale -->
        <nav class="header-nav" id="header-nav" aria-label="Navigation principale">
            <a href="/articles/QuiSommeNous">Qui sommes-nous ?</a>
            <a href="/articles/CancerLarynx">Cancer du larynx</a>
            <a href="/articles/laryngectomie">Laryngectomie</a>
            <a href="/articles/QueVaTilMArriver">Que va-t-il m'arriver ?</a>
            <a href="/articles/QuestionReponse">Questions / réponses</a>
            <a href="/articles/ContactezNous">Contactez-nous</a>
            @guest
                <a href="/login">Connexion <i class="bi bi-box-arrow-in-right"></i></a>
            @endguest
            <div class="dropdown">
                <button
                        class="hamburger-btn"
                        id="hamburger-btn"
                        aria-label="Associations régionales"
                        aria-expanded="false"
                        aria-controls="dropdown-content">
                            Dans votre région
                </button>
                <div class="dropdown-content" id="dropdown-content">
                    <p class="dropdown-title">Associations régionales</p>
                    <input type="text" placeholder="Rechercher.." id="associationRegInput"
                           aria-label="Recherche d'une association">
                    <a
                            href="https://www.mutiles-voix.com/associations/p-a-c-a/"
                            target="_blank"
                            rel="noopener noreferrer">P.A.C.A</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/poitou-charentes/"
                            target="_blank"
                            rel="noopener noreferrer">Poitou-Charentes</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/pays-de-loire/"
                            target="_blank"
                            rel="noopener noreferrer">Pays de Loire</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/hauts-de-france/"
                            target="_blank"
                            rel="noopener noreferrer">Nord Pas de Calais</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/lorraine/"
                            target="_blank"
                            rel="noopener noreferrer">Lorraine</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/limousin/"
                            target="_blank"
                            rel="noopener noreferrer">Limousin</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/ile-de-france/"
                            target="_blank"
                            rel="noopener noreferrer">Île de France</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/rhones-alpes/"
                            target="_blank"
                            rel="noopener noreferrer">Auvergne Rhône-Alpes</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/occitanie/"
                            target="_blank"
                            rel="noopener noreferrer">Occitanie</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/haute-normandie/"
                            target="_blank"
                            rel="noopener noreferrer">Haute Normandie</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/dauphine/"
                            target="_blank"
                            rel="noopener noreferrer">Dauphiné</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/franche-comte/"
                            target="_blank"
                            rel="noopener noreferrer">Franche-Comté</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/champagne-ardennes/"
                            target="_blank"
                            rel="noopener noreferrer">Champagne-Ardenne</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/bourgogne/"
                            target="_blank"
                            rel="noopener noreferrer">Bourgogne</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/bretagne/"
                            target="_blank"
                            rel="noopener noreferrer">Bretagne</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/region-auvergne/"
                            target="_blank"
                            rel="noopener noreferrer">Auvergne - Rhône-Alpes (région)</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/centre/"
                            target="_blank"
                            rel="noopener noreferrer">Centre</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/aquitaine/"
                            target="_blank"
                            rel="noopener noreferrer">Aquitaine</a>
                    <a
                            href="https://www.mutiles-voix.com/associations/alsace/"
                            target="_blank"
                            rel="noopener noreferrer">Alsace</a>

                </div>
            </div>
            @auth
                @if (auth()->user()->admin)
                    <a href="/dashboard">Panneau de contrôle</a>
                    <span>Logged in as {{auth()->user()->username}}</span>
                    <form action="/logout" method="post" style="dislay:none;" id="logout-form">
                        @csrf
                    </form>
                @endif
                <a>
                <i class="bi bi-box-arrow-right" onclick="event.preventDefault(); document.querySelector('#logout-form').submit()"></i>
                </a>
            @endauth

        </nav>
        <button
                class="mobile-menu-btn"
                id="mobile-menu-btn"
                aria-label="Ouvrir le menu principal"
                aria-expanded="false"
                aria-controls="header-nav">
                    ☰
        </button>
    </div>
    <script>
        const root = document.documentElement;
        root.classList.add("no-transition");
        requestAnimationFrame(()=>{
            requestAnimationFrame(()=>{
                root.classList.remove('no-transition')
            })
        })
        root.dataset.theme = localStorage.getItem("theme") || (window.matchMedia('(prefers-color-scheme: dark)') ? 'dark' : 'light') // Si le mode n'est pas enregistré (première visite), prendre le thème du système de l'utilisateur.
        document.getElementById('theme-toggle').checked = root.dataset.theme === 'dark'
    </script>
</header>
<button id="scrollTopBtn" aria-label="Retour en haut">↑</button>

@yield('content')
<footer class="site-footer" id="site-footer">
    <h1 class="nom-asso">U-F-M-V</h1>
    <div class="footer-bottom">
        <nav class="footer-nav" aria-label="Navigation secondaire">
            <h2 class="footer-title">Découvrir</h2>
            <ul>
                <li><a href="/articles/Actualite">Actualité</a></li>
                <li><a href="/articles/Culture">Culture</a></li>
                <li><a href="/articles/ContactezNous">Contactez-nous</a></li>
            </ul>
        </nav>
    </div>
</footer>
</body>
</html>
