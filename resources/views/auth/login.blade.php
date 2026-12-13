<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pierakstīšanās</title>
</head>
<body>
    <h1>Pierakstīties</h1>

    <form action="/login" method="post">
        @csrf

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div>
            <label for="email">E-pasts</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div>
            <label for="password">Parole</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Pierakstīties</button>
    </form>
</body>
</html>