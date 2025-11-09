<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Services\I18nService;

abstract class BaseController
{
    protected I18nService $i18n;

    public function __construct(protected string $lang, protected Request $request)
    {
        $this->i18n = new I18nService($lang);
    }

    protected function render(string $template, array $data = []): void
    {
        echo View::render($template, array_merge([
            'lang' => $this->lang,
            'i18n' => $this->i18n,
        ], $data));
    }
}
