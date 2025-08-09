<?php
class Router {
    private $routes = [
        'accueil' => 'AccueilController',
        'clients' => 'ClientsController',
        'vetements' => 'VetementsController',
        'fidelite' => 'FideliteController'
    ];

    public function dispatch() {
        $page = $_GET['page'] ?? 'accueil';
        
        if (isset($this->routes[$page])) {
            $controllerName = $this->routes[$page];
            $controller = new $controllerName();
            $controller->index();
        } else {
            // Page 404
            header("HTTP/1.0 404 Not Found");
            include '../src/Views/404.php';
        }
    }
} 