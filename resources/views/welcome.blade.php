<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sākums</title>
</head>
<body>

    @auth
        <p>Sveiks, {{ Auth::user()->first_name}}</p>

        <form action="/logout" method="post">
            @csrf
            <button type="submit">Atteikties</button>
        </form>
    @endauth

    @guest
        <p>Sveiks, viesi!</p>
        <a href="/login">Pierakstīties</a>
    @endguest


</body>
</html>