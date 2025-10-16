<?php

use Illuminate\Foundation\Application;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: base_path('routes/web.php'),
        api: base_path('routes/api.php'),       
        commands: base_path('routes/console.php'),
        health: '/up',
    )
    ->withMiddleware()
    ->withExceptions()
    ->create();
