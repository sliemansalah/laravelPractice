<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hi Page</title>
</head>
<body>
    <ul>
        <li>سليمان ماجد صلاح</li>
        <li>{{ now()->format('d/m/Y') }}</li>
        <li>php version= {{ PHP_VERSION }}</li>
        <li>laravel version= {{ app()->version() }}</li>
        <li>config('app.name')= {{config('app.name') }}</li>
        <li>bcrypt('password')= {{bcrypt('password') }}</li>
        <li>name= {{ $name }}</li>
        <li>email= {{ $email }}</li>
        <li>age= {{ $age }}</li>
        <li>status= {{ $status }}</li>
    </ul>
</body>
</html>
