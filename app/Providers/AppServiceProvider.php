<?php
// app/Providers/AppServiceProvider.php

namespace App\Providers;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        config(['app.cipher' => 'AES-256-CBC']);
        
        // أو استخدام هذا الأسلوب
        // Crypt::setCipher('AES-256-CBC');
    }
}