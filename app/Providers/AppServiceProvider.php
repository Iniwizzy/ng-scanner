<?php

namespace App\Providers;

use App\Models\AuditUpload;
use App\Policies\AuditUploadPolicy;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    protected $policies = [
        AuditUpload::class => AuditUploadPolicy::class, // <-- Tambahkan baris ini
    ];

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        $this->register();
    }
}
