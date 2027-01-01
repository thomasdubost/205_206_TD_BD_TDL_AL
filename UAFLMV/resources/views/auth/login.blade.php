@vite('resources/css/login.css')
@extends('layouts.app')
@section('title',"Admin login")
@section('head')
{{--    <link rel="stylesheet" href="{{asset("css/login.css")}}">--}}


    <script>
        function showNotif() {
            const n = document.getElementById("notif");
            n.classList.add("show");
            setTimeout(() => n.classList.remove("show"), 2000); // auto-hide
        }

        const params = new URLSearchParams(window.location.search); // Récupère les paramètres dans l'URL (?param=value)
        window.onload=()=> { // Une fois que toute la page a fini de charger
            if (params.get("error")) { // S'il y avait le paramètre error (mot de passe ou nom d'utilisateur incorrect)
                showNotif(); // Affiche la notification
                window.history.replaceState({}, '', window.location.pathname); // Et réinitialise l'URL à admin.html (sans ?error=1) lors du rechargement de la page
            }
        };
    </script>
@endsection
@section('content')
<body>
<div id="notif">❌ Mot de passe ou nom d'utilisateur incorrecte !</div>
<div class="login-div">
    <div class="ring">
        <i style="--clr:var(--cyan-ufmv);" aria-hidden="true"></i>
        <i style="--clr:var(--orange-signal);" aria-hidden="true"></i>
        <i style="--clr:var(--bleu-nuit);" aria-hidden="true"></i>
        <form class="login" action="login" method="post">
            @csrf
            <h2>Connexion</h2>
            <div class="inputBx inputText">
                <input name="username" id="username" type="text" placeholder=" " autocomplete="username"/>
                <label for="username" class="sr-only">Nom d'utilisateur</label>
            </div>
            <div class="inputBx inputText">
                <input name="password" id="password" type="password" placeholder=" " autocomplete="current-password"/>
                <label for="password" class="sr-only">Mot de passe</label>

            </div>
            <div class="inputBx">
                <input type="submit" value="Se connecter"/>
            </div>
            <span>
                @if(count($_REQUEST)>0)
                    {{join(";", $_REQUEST)}}
                @endif
            </span>
            <!--            <div class="links">-->
            <!--                <a href="#">Forget Password</a>-->
            <!--                <a href="#">Signup</a>-->
            <!--            </div>-->
        </form>
    </div>
</div>


@endsection
