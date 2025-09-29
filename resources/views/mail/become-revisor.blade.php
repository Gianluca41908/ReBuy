<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bonheur+Royale&display=swap');

        body {
            background-color: rgb(0, 0, 51);
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            overflow: hidden;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: rgb(240, 240, 240);
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            margin-top: auto;
            margin-bottom: auto;
        }

        .btn {
            display: inline-block;
            background-color: rgb(0, 0, 51);
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            color: rgb(240, 240, 240);
        }

        .text-center {
            text-align: center
        }

        .mb-4 {
            margin-bottom: 1.5rem;
        }

        .text-muted {
            color: #44494c;
            font-size: 14px;
        }

        .font-h1 {

            font-family: "Bonheur Royale", cursive;
            text-align: center;
            font-size: calc(1, 625rem+4.5vw);
            font-weight: 300;
            line-height: 1.2;

        }

        .ta {

            color: rgb(184, 134, 11);

        }
    </style>
</head>

<body>

    <div class="container">

        <h1 class="font-h1"><span class="ta">Re</span>Buy</h1>

        <h2 class="text-center mb-4">Gentile Admin, l'utente {{ $user->name }} ha richiesto di diventare revisore.</h2>
        <p class="text-muted text-center">Ecco i suoi dati:</p>
        <p class="text-muted text-center mb-4">Nome: {{ $user->name }}</p>
        <p class="text-muted text-center mb-4">Email: {{ $user->email }}</p>
        <p class="text-muted text-center mb-4">Se vuoi renderlo revisore, clicca qui:</p>
        <div class="text-center">
            <a class="btn" href="{{ route('make.revisor', compact('user')) }}">Rendi revisore</a>
        </div>
    </div>
</body>

</html>
