<?php

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| The first thing we will do is create a new Laravel application instance
| which serves as the "glue" for all the components of Laravel, and is
| the IoC container for the system binding all of the various parts.

| $app = new Illuminate\Foundation\Application(...)
| 👉 এখানে একটা নতুন Laravel Application instance বানানো হচ্ছে।
| এই $app অবজেক্ট পুরো Laravel সিস্টেমের "কেন্দ্রবিন্দু"।
| একে বলা যায় IoC Container (Inversion of Control Container),
| মানে Laravel এর সবকিছু—routes, services, events, middleware, ইত্যাদি—
| এই $app এর ভেতরে রেজিস্টার হয়ে কাজ করে।
|

| $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
| 👉 এটা মূলত লারাভেলকে বলে দেয় application-এর base path কোথায়।

| যদি .env ফাইলে APP_BASE_PATH নামে কোনো ভ্যারিয়েবল সেট করা থাকে, তাহলে সেটাই ব্যবহার করবে।

| না থাকলে dirname(__DIR__) মানে বর্তমান ফোল্ডারের এক ধাপ উপরের ডিরেক্টরিকে base path হিসেবে ব্যবহার করবে।

| উদাহরণস্বরূপ, যদি এই ফাইলটি bootstrap/app.php এ থাকে, তাহলে base path হবে project root।

*/

$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Next, we need to bind some important interfaces into the container so
| we will be able to resolve them when needed. The kernels serve the
| incoming requests to this application from both the web and CLI.
|
*/

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The instance is given to
| the calling script so we can separate the building of the instances
| from the actual running of the application and sending responses.
|
*/

return $app;
