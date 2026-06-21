<?php

namespace App\Core;

/**
 * کلاس Router
 * مسئول ثبت مسیرها (routes) و هدایت درخواست‌ها به Controller و متد مربوطه
 */
class Router
{
    private array $routes = [];

    /**
     * ثبت یک مسیر جدید
     *
     * @param string $method   متد HTTP (GET یا POST)
     * @param string $path     مسیر (مثلاً /students/edit)
     * @param string $callback رشته‌ای به فرم 'ControllerName@methodName'
     */
    public function add(string $method, string $path, string $callback): void
    {
        $this->routes[] = [
            'method'   => strtoupper($method),
            'path'     => $path,
            'callback' => $callback,
        ];
    }

    public function get(string $path, string $callback): void
    {
        $this->add('GET', $path, $callback);
    }

    public function post(string $path, string $callback): void
    {
        $this->add('POST', $path, $callback);
    }

    /**
     * اجرای مسیریابی بر اساس درخواست فعلی
     */
    public function dispatch(): void
    {
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        // حذف مسیر پایه پروژه از URI در صورت اجرا در ساب‌فولدر
        $basePath = $this->getBasePath();
        if ($basePath !== '' && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = $this->convertToRegex($route['path']);

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // حذف تطابق کامل
                [$controllerName, $methodName] = explode('@', $route['callback']);

                $controllerClass = "App\\Controllers\\{$controllerName}";

                if (!class_exists($controllerClass)) {
                    $this->notFound();
                    return;
                }

                $controller = new $controllerClass();

                if (!method_exists($controller, $methodName)) {
                    $this->notFound();
                    return;
                }

                call_user_func_array([$controller, $methodName], $matches);
                return;
            }
        }

        $this->notFound();
    }

    /**
     * تبدیل مسیر با پارامتر (مثل /students/edit/{id}) به Regex
     */
    private function convertToRegex(string $path): string
    {
        $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_-]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function getBasePath(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        return rtrim(str_replace('index.php', '', $scriptName), '/');
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo '404 - صفحه مورد نظر یافت نشد';
    }
}
