<?php
/**
 * Router Implementation
 * Simple routing system based on HTTP method and URI.
 */

// Permite separar la lógica de rutas por método HTTP
$routes = [
    'GET'    => [],
    'POST'   => [],
    'PUT'    => [],
    'DELETE' => []
];

/**
 * Registra una ruta en el sistema de enrutamiento.
 *
 * Esta función permite asociar un método HTTP y un patrón de URL
 * a un controlador y una acción específica.
 */
function addRoute($method, $pattern, $controller, $action, $middlewares = []) {

    // Variables globales
    global $routes;

    // Normaliza el método HTTP
    $method = strtoupper($method);

    // Valida que el método exista en el router
    if (!isset($routes[$method])) {
        throw new InvalidArgumentException("Método HTTP no soportado: {$method}");
    }

    // Transforma rutas tipo /api/items/{id} en expresiones regulares capturables
    $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $pattern);

    // Delimita la expresión regular para coincidencia exacta
    $pattern = "#^" . $pattern . "$#";

    // Registra la ruta
    $routes[$method][$pattern] = [
        'controller'  => $controller,
        'action'      => $action,
        'middlewares' => $middlewares
    ];
}


/**
 * Renderiza un error utilizando la vista de AuthController o Response JSON.
 *
 * @param Request $request Instancia de la petición HTTP actual.
 * @param mixed $dbpush Instancia de conexión a base de datos.
 * @param string $message Mensaje de error.
 * @param int $code Código HTTP.
 */
function renderError(Request $request, $dbpush, $message, $code) {

    // Variables globales
    $uri = $request->getUri();

    // Si la ruta comienza con /api/, enviamos error JSON
    if (strpos($uri, '/api/') === 0) {
        Response::error($message, $code);
    }

    // De lo contrario, cargamos AuthController y mostramos la vista
    if (!class_exists('AuthController')) {
        $controllerPath = __DIR__ . '/../modules/users/controllers/AuthController.php';
        if (file_exists($controllerPath)) {
            require_once $controllerPath;
        }
    }

    if (class_exists('AuthController')) {
        $controller = new AuthController($request, $dbpush);
        $controller->showError($message, $code);
        exit;
    }

    // Fallback a Response JSON si no se puede cargar el controlador
    Response::error($message, $code);
}


/**

 * Despacha la petición actual al controlador correspondiente.
 *
 * Esta función:
 * - Obtiene el método HTTP y la URI desde el objeto Request.
 * - Normaliza la URI eliminando la barra final.
 * - Busca coincidencias en las rutas registradas según el método HTTP.
 * - Evalúa cada patrón (expresión regular).
 * - Extrae parámetros dinámicos definidos en la ruta (ej: {id}).
 * - Instancia dinámicamente el controlador.
 * - Ejecuta la acción correspondiente, pasando parámetros si existen.
 *
 * Flujo general:
 * Request -> Match Route -> Extract Params -> Controller -> Action
 *
 * Ejemplo:
 * Ruta definida: /users/{id}
 * URI solicitada: /users/10
 * Resultado:
 *   $params = ['id' => 10]
 *
 * @param Request $request Instancia de la petición HTTP actual.
 *
 * @return void
 *
 * @throws RuntimeException Si el controlador o método no existe.
 */
function dispatch(Request $request, $dbpush = null) {

    // Variables globales
    global $routes;

    // Obtener datos de la request
    $method = $request->getMethod();
    $uri    = $request->getUri();

    // Normalizar URI (elimina trailing slash, excepto raíz)
    $uri = rtrim($uri, '/') ?: '/';

    // Validar existencia del método HTTP
    if (!isset($routes[$method])) {
        renderError($request, $dbpush, "Método HTTP no soportado ({$method})", 405);
        return;
    }

    // Recorrer rutas registradas para el método
    foreach ($routes[$method] as $pattern => $handler) {

        // Evaluar la expresión regular configurada
        if (preg_match($pattern, $uri, $matches)) {
            $params = [];

            // Extraer parámetros enviados por URL (solo claves string provenientes de (?P<name>...))
            $params = array_filter(
                $matches,
                fn($key) => is_string($key),
                ARRAY_FILTER_USE_KEY
            );

            // Traspaso de los handler
            $controllerPathName = $handler['controller'];
            $controllerName     = basename($controllerPathName);
            $actionName         = $handler['action'];
            $middlewares        = $handler['middlewares'] ?? [];

            // Ejecucion de Middlewares antes de la carga del controlador
            if (in_array('rate_limit', $middlewares) && RateLimiter::isBlocked(($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), Configs::APP["rateLimiterMaxAttempts"], Configs::APP["rateLimiterWindowSeconds"])) {
                renderError($request, $dbpush, "Demasiados intentos. Intente más tarde.", 429);
            }

            // Se valida sesion en el controlador
            if (in_array('auth', $middlewares)) {
                $response = UserAuth::checkSession();
                //Verifico estado
                if($response['code']!=201 && !isset($response['uid'])){
                    renderError($request, $dbpush, $response['msg'], $response['code']);
                }
            }

            // Construir ruta del controlador
            if (strpos($controllerPathName, '/') !== false) {
                $controllerPath = __DIR__ . '/../../app/' . $controllerPathName . '.php';
            } else {
                $controllerPath = __DIR__ . '/../../app/modules/' . $controllerPathName . '.php';
            }

            // Validar existencia del archivo
            if (!file_exists($controllerPath)) {
                renderError($request, $dbpush, "Controlador no encontrado ({$controllerName})", 404);
            }

            // Llamar al controlador
            require_once $controllerPath;

            // Validar existencia de la clase
            if (!class_exists($controllerName)) {
                renderError($request, $dbpush, "Clase no definida ({$controllerName})", 404);
            }

            // Instanciar controlador pasandole las dependencias
            $controllerInstance = new $controllerName($request, $dbpush);

            // Validar método (acción)
            if (!method_exists($controllerInstance, $actionName)) {
                renderError($request, $dbpush, "Método no encontrado: {$actionName} en {$controllerName}", 404);
            }

            /**
             * Ejecutar acción
             * - Si hay parámetros → se pasan en orden
             * - Si no → ejecución simple
             */
            if (!empty($params)) {
                call_user_func_array([$controllerInstance, $actionName], array_values($params));
            } else {
                $controllerInstance->$actionName();
            }

            // Ejecución exitosa
            return;

        }
    }

    // Si no hubo coincidencia (404)
    renderError($request, $dbpush, 'Este Endpoint no existe (404 Not Found)', 404);
}
