<?php

namespace App\Routing;

class Router {
    private array $routes = [];

    public function add(string $method, string $path, string $handler): void {
        $this->routes[] = [$method, rtrim($path,'/'), $handler];
    }

    public function match(string $method, string $uri): ?string {
        $path = rtrim(parse_url($uri, PHP_URL_PATH) ?? '/', '/');
        foreach ($this->routes as [$m, $p, $h]) {
            if ($m === $method && $p === $path) return $h; // "Controller@action"
        }
        return null;
    }
}
