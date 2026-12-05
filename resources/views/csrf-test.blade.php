<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengujian CSRF</title>
</head>
<body>

    <h2>Pengujian Keamanan CSRF</h2>

    <form action="/csrf-test" method="POST">
        @csrf

        <button type="submit">
            Kirim Form
        </button>
    </form>

</body>
</html>