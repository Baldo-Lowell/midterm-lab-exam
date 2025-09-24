<!DOCTYPE html>

<html>

<head>

    <title>My First Laravel App</title>

    <link rel="stylesheet" href="{{ asset('css/hello.css') }}">

</head>

<body>

    <div class="container">

        <h1>{{ $message }}</h1>

        <p>Welcome to Laravel development!</p>

        <p>You've successfully created your first Laravel application.</p>

        <div class="time">

            <p>Current time: {{ date('Y-m-d H:i:s') }}</p>

        </div>

    </div>

</body>

</html>