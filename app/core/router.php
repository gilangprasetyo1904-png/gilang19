<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, array $handler, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    private function addRoute(string $method, string $path, array $handler, array $middlewares): void
    {
        $normalized = '/' . trim($path, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }

        // Tangkap semua karakter selain '/' termasuk tanda hubung (-) pada {orderNumber} atau {slug}
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $normalized);
        $regex = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $normalized,
            'regex' => $regex,
            'handler' => $handler,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(string $requestUri, string $requestMethod): void
    {
        $method = strtoupper($requestMethod);
        $uri = rawurldecode($requestUri);

        // 1. Hapus prefix berdasarkan lokasi script (baik /toko-komputer-gilang/public maupun /toko-komputer-gilang)
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        $rootDir = preg_replace('#/public$#', '', $scriptDir);

        if ($scriptDir !== '' && str_starts_with($uri, $scriptDir)) {
            $uri = substr($uri, strlen($scriptDir));
        } elseif ($rootDir !== '' && str_starts_with($uri, $rootDir)) {
            $uri = substr($uri, strlen($rootDir));
        }

        // 2. Hapus sisa awalan /public atau /index.php jika masih terbawa dari .htaccess / base_url()
        $uri = preg_replace('#^/public(?=/|$)#', '', $uri);
        $uri = preg_replace('#^/index\.php(?=/|$)#', '', $uri);

        $uri = '/' . trim($uri, '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['regex'], $uri, $matches)) {
                array_shift($matches);

                $this->runMiddlewares($route['middlewares']);

                [$controllerClass, $action] = $route['handler'];
                $controller = new $controllerClass();
                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        http_response_code(404);
        echo '<div style="font-family:sans-serif;text-align:center;padding:60px;">
                <h2>404 - Halaman Tidak Ditemukan</h2>
                <p style="color:#666;">Rute <code>' . htmlspecialchars($uri, ENT_QUOTES, 'UTF-8') . '</code> tidak terdaftar.</p>
                <a href="javascript:history.back()">&larr; Kembali</a>
              </div>';
    }

    private function runMiddlewares(array $middlewares): void
    {
        foreach ($middlewares as $middleware) {
            if ($middleware === 'auth') {
                if (empty($_SESSION['user'])) {
                    Session::flash('error', 'Silakan login terlebih dahulu.');
                    header('Location: ' . base_url('login'));
                    exit;
                }
            } elseif (str_starts_with($middleware, 'role:')) {
                $requiredRole = substr($middleware, 5);
                $userRole = $_SESSION['user']['role'] ?? '';
                if ($userRole !== $requiredRole) {
                    http_response_code(403);
                    exit('Akses ditolak: Anda tidak memiliki izin untuk membuka halaman ini.');
                }
            }
        }
    }
}