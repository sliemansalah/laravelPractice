<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blade Basics</title>
</head>
<body>
 {{-- هذا تعليق في Blade - لن يظهر في HTML --}}

    {{-- عرض المتغيرات --}}
    <h1>{{ $title }}</h1>

    {{-- Blade يحمي من XSS تلقائياً --}}
    <p>{{ $userInput }}</p>

    {{-- لعرض HTML غير محمي (خطر!) --}}
    {!! $htmlContent !!}

    {{-- عرض مع قيمة افتراضية --}}
    <p>{{ $name ?? 'ضيف' }}</p>

    {{-- عمليات حسابية --}}
    <p>2 + 2 = {{ 2 + 2 }}</p>

    {{-- استدعاء functions --}}
    <p>اليوم: {{ date('d-m-Y') }}</p>
</body>
</html>
