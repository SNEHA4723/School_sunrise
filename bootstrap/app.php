<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
       $middleware->alias(
        [
            'admin.guest'=>\App\Http\Middleware\Adminredirect::class,
            'admin.auth'=>\App\Http\Middleware\AdminAuthenticate::class,
           
             'student.guest'=>\App\Http\Middleware\RedirectIfStudentAuthenticated::class,
            'student.auth'=>\App\Http\Middleware\StudentAuth::class,
            'teacher.guest'=>\App\Http\Middleware\RedirectifTeacherAuthenticated::class,
            'teacher.auth'=>\App\Http\Middleware\TeacherAuth::class,

        ]
       );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
