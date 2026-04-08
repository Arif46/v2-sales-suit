<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        // \App\Http\Middleware\TrustProxies::class,
        // \Barryvdh\Cors\HandleCors::class,
        \Illuminate\Http\Middleware\HandleCors::class,
        'App\Http\Middleware\HttpsProtocol'
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\CheckInitialSetup::class
        ],

        'api' => [
            'throttle:60,1',
            'bindings',
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'applyuser' => \App\Http\Middleware\RedirectIfNotApplyuser::class,
        'applyuser.guest' => \App\Http\Middleware\RedirectIfApplyuser::class,
        'student' => \App\Http\Middleware\RedirectIfNotStudent::class,
        'student.guest' => \App\Http\Middleware\RedirectIfStudent::class,
        'agent' => \App\Http\Middleware\RedirectIfNotAgent::class,
        'agent.guest' => \App\Http\Middleware\RedirectIfAgent::class,
        'admin' => \App\Http\Middleware\RedirectIfNotAdmin::class,
        'admin.guest' => \App\Http\Middleware\RedirectIfAdmin::class,
        'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'role' => \Spatie\Permission\Middlewares\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middlewares\PermissionMiddleware::class,
        'role_or_permission' => \Spatie\Permission\Middlewares\RoleOrPermissionMiddleware::class,
        'check_student_lead' => \App\Http\Middleware\CheckStudentLeadAssociation::class,
        'api_student_lead'=>\App\Http\Middleware\ApiStudentLeadAssociation::class,
        'sub_agent_check'=>\App\Http\Middleware\MainAgent::class,
        'student_lead_cookie'=>\App\Http\Middleware\CheckStudentLeadCookie::class,
        'check_billing_account'=>\App\Http\Middleware\CheckBillingAccount::class,
        'check.cron-job-token'=>\App\Http\Middleware\CheckCronJobToken::class,
        'check.pm-wh-token'=>\App\Http\Middleware\CheckPostmarkWebhookToken::class,
		'check.admin-status'=>\App\Http\Middleware\CheckAdminStatus::class,
        'check.api.key' => \App\Http\Middleware\CheckApiKey::class,
    ];
}
