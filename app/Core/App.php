<?php

declare(strict_types=1);

namespace App\Core;

final class App
{
    public static function run(): void
    {
        $request = Request::fromGlobals();
        Localization::setCurrent($request->lang());
        Localization::resetService();

        $router = new Router($request);
        $router->dispatch();
    }
}
