<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عن المشروع</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            line-height: 1.8;
        }
        h1 {
            color: #667eea;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-right: 5px solid #667eea;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1>عن هذا المشروع</h1>

    <div class="info-box">
        <h2>📚 ماذا تعلمت؟</h2>
        <ul>
            <li>تثبيت Laravel</li>
            <li>إنشاء أول مشروع</li>
            <li>استكشاف هيكل Laravel</li>
            <li>إنشاء Routes</li>
            <li>إنشاء Views</li>
        </ul>
    </div>

    <div class="info-box">
        <h2>🚀 ماذا بعد؟</h2>
        <p>في الدروس القادمة سنتعلم:</p>
        <ul>
            <li>Controllers</li>
            <li>Blade Templates</li>
            <li>Database & Models</li>
            <li>Authentication</li>
            <li>وأكثر!</li>
        </ul>
    </div>

    <p style="text-align: center; color: #999; margin-top: 50px;">
        Laravel {{ app()->version() }} | PHP {{ PHP_VERSION }}
    </p>
</body>
</html>
