<?php
/**
 * Clase UserAuth (Autenticación basada en Sesiones y Cookies persistentes)
 *
 * Gestiona:
 * - Inicio de sesión y creación de sesión (Cookies)
 * - Validación de sesión activa y restauración mediante cookies
 * - Cierre de sesión
 *
 * @package App\Auth
 */
class UserAuth {

    /****************************************************************************************/
    /*                                   Metodos Publicos                                   */
    /****************************************************************************************/

    /**
     * Valida la existencia y vigencia de la sesión del usuario.
     *
     * El método verifica si existe una sesión activa en el servidor. Si no existe,
     * intenta restaurarla utilizando una cookie de persistencia. Posteriormente,
     * valida que el usuario asociado continúe activo en la base de datos.
     *
     * En caso de no existir sesión válida o si el usuario está inactivo,
     * se responde con un error HTTP 401.
     *
     * @return array Datos de la sesión del usuario autenticado.
     *
     * @throws Response Retorna una respuesta de error 401 si:
     *                  - La sesión no existe o expiró.
     *                  - El usuario no existe.
     *                  - El usuario está inactivo.
     */
    public static function checkSession() {

        // Instanciar el modelo de usuario para validar el estado actual
        $user = new user();

        // Verificar si la sesión ya está activa
        if (!isset($_SESSION['user'])) {

            // Intentar reabrir sesión mediante cookie de persistencia
            if (isset($_COOKIE['remember_user'])) {

                // Se instancia la clase
                $ServerServer = new FunctionsServerData();

                // Se obtienen los datos de la cockie
                $userData = json_decode($_COOKIE['remember_user'], true);

                // Validar que el usuario de la cookie siga siendo válido y activo y que la cockie sea del dia actual
                if ($user->find($userData['userid']) && $user->status === 'A' && $userData['date'] == $ServerServer->fechaActual()) {
                    // Restaurar la sesión en el servidor
                    $_SESSION['user'] = [
                        'uid'      => $user->id,
                        'uname'    => $user->name,
                        'login_at' => time()
                    ];
                }
            }

            // Validar si la sesión pudo ser restaurada correctamente
            // Si no existe una sesión válida, se responde con error 401
            if (!isset($_SESSION['user'])) {
                // Retornar error de autenticación
                return [
                    'msg'  => 'Sesión no iniciada o expirada',
                    'code' => 401
                ];
            }
        }

        // Obtener los datos almacenados en la sesión activa
        $userData = $_SESSION['user'];

        // Verificar que el usuario exista y continúe activo en la base de datos
        if (!$user->find($userData['uid']) || $user->status !== 'A') {

            // Cerrar la sesión actual y limpiar los datos asociados
            self::logout();

            // Retornar error de autenticación
            return [
                'msg'  => 'Sesión inválida o usuario inactivo',
                'code' => 401
            ];
        }

        // Retornar los datos de la sesión validada
        return $userData;
    }

    /**
     * Realiza el proceso de autenticación de usuario.
     *
     * El método valida las credenciales recibidas, verifica la existencia
     * y estado del usuario, crea una sesión activa en el servidor y genera
     * una cookie persistente para mantener la autenticación temporal.
     *
     * Si la autenticación es exitosa, retorna información básica del usuario.
     * En caso de error o validación fallida, retorna un arreglo con el estado
     * y mensaje correspondiente.
     *
     * @param string $username Nombre de usuario utilizado para autenticación.
     * @param string $password Contraseña ingresada por el usuario.
     *
     * @return array Resultado del proceso de autenticación:
     *               - status: Código de estado de la operación.
     *               - message: Mensaje descriptivo.
     *               - data: Información del usuario autenticado si el login es exitoso.
     */
    public static function login($username, $password) {

        // Validación básica de parámetros requeridos
        if (empty($username) || empty($password)) {
            return ['status' => 400, 'message' => 'Parámetros incompletos.'];
        }

        // Instancia del modelo de usuario
        $user = new user();

        // Validar existencia del usuario
        if (!$user->find($username)) {
            return self::unauthorized();
        }

        // Validar contraseña utilizando hash MD5
        if ($user->pass !== md5($password)){
            return self::unauthorized();
        }

        // Verificar que el usuario se encuentre activo
        if ($user->status !== 'A') {
            return self::userInactive();
        }

        // Validar que el usuario posea un identificador válido
        // antes de crear la sesión
        if(!empty($user->id)){

            // Crear sesión activa en el servidor
            $_SESSION['user'] = [
                'uid'      => $user->id,
                'uname'    => $user->name,
                'login_at' => time()
            ];

            // Se instancia la clase
            $ServerServer = new FunctionsServerData();

            // Generar el contenido persistente de la cookie
            $cockieVal = json_encode([
                'userid'  => $user->id,
                'date'    => $ServerServer->fechaActual()
            ]);

            // Crear cookie persistente de autenticación
            setcookie(
                'remember_user',  // Nombre cockie
                $cockieVal,       // Valor
                time() + (86400), // Tiempo de expiracion de 1 dia
                '/',              // Path
                '',               // Domain
                false,            // Secure
                true              // Http Only
            );

            // Retornar respuesta exitosa con información del usuario
            return [
                'status' => 200,
                'message' => 'Login exitoso',
                'data' => [
                    'userid'      => $user->id,
                    'idformatted' => self::formatText($user->id),
                    'name'        => self::formatText($user->name),
                    'lastn'       => self::formatText($user->lastn),
                    'lastnm'      => self::formatText($user->lastnm),
                ]
            ];
        }

        // Retornar error genérico si no fue posible completar el login
        return [
            'status'  => 400,
            'message' => 'Error desconocido.'
        ];
    }

    /**
     * Cierra la sesión activa del usuario y elimina las cookies asociadas.
     *
     * El método verifica si existe una sesión activa en el servidor.
     * Si la sesión está iniciada:
     * - Limpia las variables de sesión.
     * - Elimina la cookie nativa de sesión de PHP.
     * - Elimina la cookie personalizada de persistencia.
     * - Destruye completamente la sesión actual.
     *
     * @return bool Retorna true al finalizar el proceso de cierre de sesión.
     */
    public static function logout() {

        // Verificar si existe una sesión activa en PHP
        if (session_status() === PHP_SESSION_ACTIVE) {

            // Limpiar todas las variables almacenadas en sesión
            $_SESSION = [];

            // Verificar si PHP utiliza cookies para manejar sesiones
            if (ini_get("session.use_cookies")) {

                // Obtener los parámetros actuales de la cookie de sesión
                $params = session_get_cookie_params();

                // Invalidar la cookie de sesión nativa de PHP
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }

            // Eliminar la cookie personalizada de persistencia
            setcookie('remember_user', '', time() - 42000, '/');

            // Destruir completamente la sesión activa
            session_destroy();
        }

        // Confirmar finalización del proceso
        return true;
    }

    /****************************************************************************************/
    /*                                   Metodos Privados                                   */
    /****************************************************************************************/

    // Respuesta estándar: credenciales inválidas
    private static function unauthorized() {
        return [
            'status'  => 401,
            'message' => 'Usuario y contraseña incorrectos'
        ];
    }

    // Respuesta estándar: usuario inactivo
    private static function userInactive() {
        return [
            'status'  => 403,
            'message' => 'Usuario inactivo'
        ];
    }

    // Formatea texto (normaliza capitalización)
    private static function formatText($value) {
        return ucwords(mb_strtolower($value, 'UTF-8'));
    }
}
