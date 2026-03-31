<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/app.css')}}">
    <title>Gestion de Clinique</title>
    <style>
        header{
            background-color:darkgreen;
            text-align: center;
            padding: 40px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 1);
        }
        footer{
            background-color: rgb(138, 132, 132);
            color:white;
            padding: 100px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Clinique Aldalbert</h1>
    </header>
    <nav>
        <a href="{{ route('administrateur.dashboard')}}">Tableau de board</a>
        <a href="{{ route('administrateur.utilisateurs')}}">Utilisateurs</a>
        <a href="{{ route('administrateur.services')}}">Services</a>
        <form method="POST" action="{{ route('logout')}}">
            @csrf
            <button type="submit">Deconnexion</button>
        </form>
    </nav>

    <main>
        {{--Afficher les messages de succes--}}
        @if(session('success'))
        <div class="alert-success">{{ session('success')}}</div>
        @endif

        {{--Chaque page remplira ce bloc--}}
        @yield('main')
    </main>

    <footer>
        <h1>&copy; 2025-2026</h1>
    </footer>
    
</body>
</html>