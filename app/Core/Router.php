<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\AdminController;
use App\Controllers\CatalogController;
use App\Controllers\DownloadController;
use App\Controllers\HomeController;
use App\Controllers\ItemController;
use App\Controllers\ProfileController;
use App\Controllers\SearchController;
use App\Api\CommentsApi;
use App\Api\CommentsStream;

final class Router
{
    public function __construct(private readonly Request $request)
    {
    }

    public function dispatch(): void
    {
        $path = $this->request->path();
        $method = $this->request->method();
        $lang = $this->request->lang();

        switch (true) {
            case $path === '/' || $path === '':
                (new HomeController($lang, $this->request))->index();
                break;
            case $path === '/search':
                (new SearchController($lang, $this->request))->index();
                break;
            case str_starts_with($path, '/catalog'):
                (new CatalogController($lang, $this->request))->handle($path);
                break;
            case str_starts_with($path, '/item/'):
                $slug = substr($path, strlen('/item/')) ?: null;
                (new ItemController($lang, $this->request))->show($slug);
                break;
            case str_starts_with($path, '/profile/'):
                $slug = substr($path, strlen('/profile/')) ?: null;
                (new ProfileController($lang, $this->request))->show($slug);
                break;
            case str_starts_with($path, '/admin'):
                (new AdminController($lang, $this->request))->dispatch($path, $method);
                break;
            case $path === '/api/comments':
                (new CommentsApi($lang, $this->request))->dispatch($method);
                break;
            case $path === '/api/comments/stream':
                (new CommentsStream($lang, $this->request))->stream();
                break;
            case $path === '/download':
                (new DownloadController($lang, $this->request))->serve($this->request->query());
                break;
            default:
                http_response_code(404);
                echo View::render('errors/404.php', [
                    'title' => '404',
                    'meta' => [
                        'title' => '404 — '.Config::get('app.name'),
                        'description' => 'Page not found',
                    ],
                ]);
        }
    }
}
