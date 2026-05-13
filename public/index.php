<?php
/**
 * Entry Point (Front Controller)
 * Intercepta y rutea todas las peticiones desde el cliente hacia el backend.
 */

// Configurar cookies de sesión para que duren 1 día (86400 segundos)
session_set_cookie_params([
    'lifetime' => 86400,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

// Manejo seguro de Errores (no exponer lógica a los usuarios)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Ocultar errores puros en producción

set_exception_handler(function($exception) {
    // Loguear el error real de forma segura (invisible al cliente)
    $logFile      = __DIR__ . '/../security/error.log';
    $errorMessage = "[" . date('Y-m-d H:i:s') . "] " . $exception->getMessage() . " en " . $exception->getFile() . ":" . $exception->getLine() . PHP_EOL;
    @file_put_contents($logFile, $errorMessage, FILE_APPEND);

    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status'  => 500,
        'message' => 'Error Interno del Servidor',
        'data'    => 'Ha ocurrido un problema inesperado. Por favor, inténtelo más tarde.',
    ]);
    exit;
});


// Cargar la configuracion de la base de datos
$dbpush = ''; //nada de momento

// Archivos con funciones/configs globales → carga explícita obligatoria
require_once __DIR__ . '/../app/Configs.php';
require_once __DIR__ . '/../app/system/AuditLogger.php';
require_once __DIR__ . '/../app/system/RateLimiter.php';
require_once __DIR__ . '/../app/system/BaseController.php';

// Clases → autoloader
spl_autoload_register(function ($class) {
    //Se listan las carpetas con los modulos
    $arrDirectory   = array();
    $arrDirectory[] = '/../app/class/';
    $arrDirectory[] = '/../app/core/';
    $arrDirectory[] = '/../app/functions/';
    $arrDirectory[] = '/../app/ui/';
    //recorro las carpetas
    foreach ($arrDirectory as $dir) {
        $file = __DIR__ . $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return; // Detener la búsqueda si ya se encontró el archivo
        }
    }
});

// Inicializar la Request global
$request = new Request();

// Cargar Rutas Globales
require_once __DIR__ . '/../app/system/API.php';
require_once __DIR__ . '/../app/Routes.php';
require_once __DIR__ . '/../app/MenuConfig.php';

// Iniciar Rutaje y Controlador inyectando DB
dispatch($request, $dbpush);
