<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    private string $method;
    private string $uri;
    private string $path;
    private string $lang;
    private array $segments;
    private array $query;
    private array $post;

    private function __construct()
    {
    }

    public static function fromGlobals(): self
    {
        $self = new self();
        $self->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $self->uri = $_SERVER['REQUEST_URI'] ?? '/';
        $self->query = $_GET ?? [];
        $self->post = $_POST ?? [];

        $path = parse_url($self->uri, PHP_URL_PATH) ?: '/';
        $segments = array_values(array_filter(explode('/', $path)));

        $supported = Config::get('app.supported_langs', ['ru']);
        $defaultLang = Config::get('app.default_lang', 'ru');
        $lang = $defaultLang;

        if (isset($segments[0]) && in_array($segments[0], $supported, true)) {
            $lang = array_shift($segments);
        }

        $self->segments = $segments;
        $self->lang = $lang;
        $self->path = '/' . implode('/', $segments);
        if ($self->path === '//') {
            $self->path = '/';
        }
        if ($self->path === '/') {
            $self->segments = [];
        }

        return $self;
    }

    public function method(): string
    {
        return $this->method;
    }

    public function uri(): string
    {
        return $this->uri;
    }

    public function path(): string
    {
        return $this->path === '' ? '/' : $this->path;
    }

    public function lang(): string
    {
        return $this->lang;
    }

    public function segments(): array
    {
        return $this->segments;
    }

    public function query(): array
    {
        return $this->query;
    }

    public function post(): array
    {
        return $this->post;
    }
}
