<?php
// এটাই Laravel-এর শুরু করার
// এক লাইনের সারাংশ

// Maintenance মোড কি না চেক করে

// Composer autoload চালু করে

// Application বানায়

// Kernel বানায়

// Request নেয়

// Response পাঠায়

// সব শেষে cleanup করে

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

// এখানে Laravel শুরুর সময়টা সেভ করা হচ্ছে।
// এটা পরে অ্যাপ কত সময় নিয়েছে সেটা মাপতে কাজে লাগে।
define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is in maintenance / demo mode via the "down" command
| we will load this file so that any pre-rendered content can be shown
| instead of starting the framework, which could cause an exception.

যদি আপনি php artisan down চালান → Laravel একটা maintenance.php ফাইল তৈরি করে।
এই চেকটা দেখে Laravel অ্যাপ চালানোর বদলে সেই Maintenance পেজ দেখায়।
|
*/

if (file_exists(__DIR__.'/../storage/framework/maintenance.php')) {
    require __DIR__.'/../storage/framework/maintenance.php';
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.

Composer-এর autoload লোড করা হচ্ছে।
মানে Laravel-এর সব ক্লাস, লাইব্রেরি এখন থেকে অ্যাক্সেসযোগ্য।
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|

*/

// এখানে Laravel-এর মূল Application object বানানো হচ্ছে।
// এখানে সার্ভিস কনটেইনার, environment, config সবকিছু সেটআপ হয়।
$app = require_once __DIR__.'/../bootstrap/app.php';

// Kernel হচ্ছে Laravel-এর মস্তিষ্ক।
// এখানে Middleware, Route, Request lifecycle কন্ট্রোল হয়।
$kernel = $app->make(Kernel::class);

// Kernel সেই request প্রসেস করছে → কোন route, কোন controller চালাতে হবে ঠিক করছে।
$response = tap($kernel->handle(
    $request = Request::capture() //ব্রাউজার থেকে আসা request ধরা হচ্ছে।
))->send(); //অবশেষে response (যেমন HTML view) ব্রাউজারে পাঠিয়ে দিচ্ছে।

$kernel->terminate($request, $response); //সবকিছু শেষ হলে Kernel cleanup করে, লগ লেখে, event চালায়।
