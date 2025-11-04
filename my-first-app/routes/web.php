<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

Route::get('/hello', function () {
    return '<h1 style="text-align:center; margin-top:100px; color:#667eea;">مرحباً من Laravel! 👋</h1>';
});

// Route مع parameter
Route::get('/hello/{name}', function ($name) {
    return "<h1 style='text-align:center; margin-top:100px; color:#764ba2;'>مرحباً {$name}! 🎉</h1>";
});

Route::get('/about', function () {
    return view('about');
});


// Route::get('/hi', function () {
//     return view('hi',[
//         'name' => 'سليمان',
//         'email' => 'sliemansalah2018@gmail.com',
//     ])->with('age',33)->with('status', 'Active');
// });

Route::get('/hi', function () {
    $name = "محمد";
    $email = "mohammed@gmail.com";
    $age = 45;
    $status = "InActive";
    return view('hi',compact('name','email','age','status'));
});


Route::get('/contact', function () {
    return view('contact');
});


Route::get('/hi-laravel', function () {
    return 'مرحباً بك في Laravel!';
});

Route::get('/hello-first', function () {
    return '<h1>مرحباً!</h1><p>هذا أول تطبيق Laravel لي</p>';
});

Route::get('/api/user', function () {
    return [
        'name' => 'أحمد محمد',
        'email' => 'ahmed@example.com',
        'age' => 25
    ];
});

Route::get('/user/{name?}', function ($name = 'زائر') {
    return "مرحباً، {$name}!";
});

Route::get('/post/{postId}/comment/{commentId}', function ($postId, $commentId) {
    return "Post ID: {$postId}, Comment ID: {$commentId}";
});

Route::get('/greet/{name?}', function ($name = 'ضيف') {
    return "مرحباً، {$name}!";
});

Route::get('/product/{id}', function ($id) {
    return "Product ID: {$id}";
})->where('id', '[0-9]+');

Route::get('/profile/{username}/{id}', function ($username, $id) {
    return "Username: {$username}, ID: {$id}";
})->where([
    'username' => '[a-zA-Z]+',
    'id' => '[0-9]+'
]);

Route::get('/dashboard', function () {
    return 'لوحة التحكم';
})->name('dashboard');

Route::get('/go-to-dashboard', function () {
    return redirect()->route('dashboard');
});

Route::get('/articles', function () {
    return 'عرض جميع المقالات';
});

Route::post('/articles', function () {
    return 'إنشاء مقال جديد';
});

Route::put('/articles/{id}', function ($id) {
    return "تحديث المقال رقم {$id}";
});


Route::delete('/articles/{id}', function ($id) {
    return "حذف المقال رقم {$id}";
});

Route::match(['get', 'post'], '/form', function () {
    return 'هذا الـ route يقبل GET و POST';
});


Route::any('/anything', function () {
    return 'يقبل أي HTTP method';
});

Route::prefix('admin')->group(function () {
    // /admin/dashboard
    Route::get('/dashboard', function () {
        return 'لوحة تحكم المدير 1';
    });

    // /admin/users
    Route::get('/users', function () {
        return 'قائمة المستخدمين';
    });

    // /admin/settings
    Route::get('/settings', function () {
        return 'إعدادات النظام';
    });
});


Route::name('admin2.')->group(function () {
    Route::get('/admin2/dashboard', function () {
        return 'لوحة تحكم المدير 2';
    })->name('dashboard'); // اسمه: admin.dashboard

    Route::get('/admin2/profile', function () {
        return 'ملف المدير الشخصي';
    })->name('profile'); // اسمه: admin.profile
});

Route::get('/about2', function () {
    return view('about2', [
        'title' => 'من نحن',
        'description' => 'نحن شركة رائدة في مجال البرمجة'
    ]);
});

Route::view('/terms', 'terms', [
    'title' => 'الشروط والأحكام',
    'lastUpdate' => '2025-01-01'
]);

Route::redirect('/old-page', '/new-page');
Route::redirect('/old-url', '/new-url', 301);
Route::permanentRedirect('/very-old-page', '/current-page');


Route::fallback(function () {
    return '<p style="color:red;text-align: center;margin:20% 0;font-size:3rem;font-weight:bold;">عذراً! الصفحة التي تبحث عنها غير موجودة.</p>';
});

Route::get('my-name', function () {
    return 'My name is slieman';
});

Route::get('square/{id}', function ($id) {
    return $id * $id;
})->where('id','[0-9]+');


Route::prefix('api/v1')->group(function () {
    // /api/v1/users
    Route::get('/users', function () {
        return 'عرض المستخدمين';
    });

    // /api/v1/admins
    Route::get('/admins', function () {
        return 'عرض المدراء';
    });
});

Route::name('api.v2.')->group(function () {
    Route::get('/api/v2/users', function () {
        return 'عرض المستخدمين 2';
    })->name('users'); // اسمه: admin.dashboard

    Route::get('/api/v2/admins', function () {
        return 'عرض المدراء 2';
    })->name('admins'); // اسمه: admin.profile
});

Route::get('test/profile', function(){
    return "test profile";
});
Route::get('test/{id}', function($id){
    return "test {$id}";
});


Route::get('blade-basics', function(){
    $title= "title";
    $userInput= "userInput";
    $htmlContent= "<h1>html content</h1>";
    $name= "slieman";
    return view('blade-basics',compact('title', 'userInput','htmlContent', 'name'));
})->name('blade-basics');
