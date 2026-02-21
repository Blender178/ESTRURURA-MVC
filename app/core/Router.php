<?php 

require_once('../app/controllers/homeController.php');
require_once('../app/controllers/errors/httperrorController.php');
class Router
{
    public function dispatch($url)
        {
            $url = trim($url, '/');
            $parts = $url ? explode('/', $url) : [];

            $controllername = $parts[0] ?? 'home';
            $controllername = ucfirst($controllername) . 'Controller';

            $actionname = $parts[1] ?? 'index';

            if (!class_exists($controllername)) {
                return $this->error();
            }

            $controller = new $controllername();

            if (!method_exists($controller, $actionname)) {
                return $this->error();
            }

            $params = array_slice($parts, 2);

            // 🔎 Validação de parâmetros
            $reflection = new ReflectionMethod($controller, $actionname);

            $requiredParams = $reflection->getNumberOfRequiredParameters();
            $totalParams = $reflection->getNumberOfParameters();

            if (
                count($params) < $requiredParams ||
                count($params) > $totalParams
            ) {
                return $this->error();
            }

            call_user_func_array([$controller, $actionname], $params);
        }

        private function error()
        {
            $controller = new httperrorController();
            $controller->NotFound();
        }
}
