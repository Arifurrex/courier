# clt shiht v for preview 

# Laravel Project Bootstrapping Flow

এই ডকুমেন্টে Laravel প্রজেক্ট কীভাবে **start হয়** এবং কীভাবে **theme load হয়** তা step by step ব্যাখ্যা করা হলো।  

---

## 🔹 Flow Overview

public/index.php
→ bootstrap/app.php
→ config/app.php
→ AppServiceProvider
→ ThemeServiceProvider
→ Qirolab Theme Package
→ themes/qwintry/views/theme/index.blade.php


public/index.php
→ themes/qwintry/views/theme/layout/layout-theme.blade
→ this is master page where include header footer and content and css and js

---


## 1. `public/index.php`
- Laravel এর **entry point**।
- Load করে:
  - Composer `autoload.php`
  - Application instance (`bootstrap/app.php`)
- `$app` তৈরি হয় → যেটা Laravel এর **Service Container (IoC)**।
- `$kernel` resolve হয় (`App\Http\Kernel`)।
- Request → Kernel → Response → Cleanup।

---

## 2. `bootstrap/app.php`
- Application object তৈরি হয়।
- Kernel bindings করা হয়।
- Config এবং Service Providers লোড করার প্রস্তুতি নেয়।

---

## 3. `config/app.php`
- Define করে:
  - Application settings (name, env, debug ইত্যাদি)।
  - **Service Providers list**।
  - Facades aliases।
- এখান থেকেই Laravel **সব ServiceProvider load করে**।

---

## 4. `AppServiceProvider`
- কাস্টম logic/service binding করার জায়গা।
- এখানে **`ThemeServiceProvider` register করা হয়েছে**।

---

## 5. `ThemeServiceProvider`
- নির্ধারণ করে কোন **Theme load হবে**।
- Database থেকে theme select করা হয়।
- **Qirolab Theme Package** ব্যবহার করে theme register করা হয়।
- Theme এর views কোথায় পাওয়া যাবে তা নির্ধারণ করা হয়:


themes/{themeName}/views/


---

## 6. Theme Views
- যদি Database থেকে theme হিসেবে `qwintry` select হয়:

themes/qwintry/views/theme/index.blade.php

- এটিই মূল front-end **starting view**।

---

## ✅ Summary
1. `index.php` → Request handling শুরু করে।
2. `bootstrap/app.php` → App তৈরি করে।
3. `config/app.php` → Config & Service Providers load হয়।
4. `AppServiceProvider` → Custom providers register করে।
5. `ThemeServiceProvider` → Database থেকে theme load করে।
6. `themes/qwintry/views/...` → Final theme view render হয়।

----


# For Backend 

##  frontend
public/index.php
→ bootstrap/app.php
→ config/app.php
→ AppServiceProvider
→ ThemeServiceProvider
→ Qirolab Theme Package
→ themes/qwintry/views/theme/index.blade.php

##  frontend theke backend jawa
1. in themes/qwintry/views/theme/index.blade.php
2. themes/qwintry/views/theme/layout/layout-theme.blade.php
3. themes/qwintry/views/theme.layout.layout-components.header
4. header.blade.php file ei link ta acehe `<a href="{{ fr_route('admin.dashboard') }}">` 


## admin.dahboard
1. `<a href="{{ fr_route('admin.dashboard') }}">`  ei link e click korle 
2. route define kora ache route/admin.php file e `Route::get('/dashboard', 'HomeController@index')->name('admin.dashboard');`
3. `HomeController` paba App\Http\Controllers\Admin\homecontroller
4. `HomeController` er index() method e return `view($adminTheme.'.pages.dashboard');`
5. `view($adminTheme.'.pages.dashboard');` mane `resources\views\adminLte\pages\dashboard.blade.php`


