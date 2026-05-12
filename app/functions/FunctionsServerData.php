<?php
/*******************************************************************************************************************/
/*                                              Se define la clase                                                 */
/*******************************************************************************************************************/
class FunctionsServerData {

	/*******************************************************************************************************************/
	/*                                                                                                                 */
	/*                                                  Metodos                                                        */
	/*                                                                                                                 */
	/*******************************************************************************************************************/
	/************************************************************************************************************/
	/**
     * Obtiene la fecha actual configurada para la zona horaria de Chile.
     * Establece el huso horario 'America/Santiago' y retorna la fecha en formato ISO 8601 extendido.
     *
     * @return string Fecha actual en formato YYYY-MM-DD (ej: 2026-04-04).
	 *
	 * @example
	 * ```php
	 * $ServerServer->fechaActual(); //devuelve la fecha actual con formato 2024-07-01
	 * ```
	 *
     */
    public function fechaActual($format = "Y-m-d"): string {

        /********************** Si todo esta ok **********************/
        // Establecer la zona horaria predeterminada a Chile para asegurar consistencia en los datos
        date_default_timezone_set('America/Santiago');

        /********************** Retorno datos  **********************/
        // Devolvemos la fecha actual utilizando el separador de guion
        return date($format);

    }

    /************************************************************************************************************/
	/**
     * Obtiene la fecha actual de Chile sin caracteres separadores.
     * Útil para la generación de nombres de archivos, folios o procesos que requieren un formato compacto.
     *
     * @return string Fecha actual en formato YYYYMMDD (ej: 20260404).
	 *
	 * @example
	 * ```php
	 * $ServerServer->fechaActualAlternative(); //devuelve la fecha actual con formato 20240701
	 * ```
	 *
     */
    public function fechaActualAlternative(): string {

        /********************** Si todo esta ok **********************/
        // Configura la zona horaria local de Chile
        date_default_timezone_set('America/Santiago');

        /********************** Retorno datos  **********************/
        // Retorna la cadena numérica representativa de la fecha
        return date("Ymd");

    }

    /************************************************************************************************************/
	/**
     * Obtiene la hora actual configurada para la zona horaria de Chile.
     * Retorna la representación del tiempo en formato de 24 horas con separadores de dos puntos.
     *
     * @return string Hora actual en formato HH:ii:ss (ej: 18:28:58).
	 *
	 * @example
	 * ```php
	 * $ServerServer->horaActual(); //devuelve la hora actual con formato 18:28:58
	 * ```
	 *
     */
    public function horaActual($format = "H:i:s"): string {

        /********************** Si todo esta ok **********************/
        // Asegura que la hora corresponda al huso horario de Chile
        date_default_timezone_set('America/Santiago');

        /********************** Retorno datos  **********************/
        // Genera la cadena de tiempo con formato estándar de base de datos
        return date($format);

    }

    /************************************************************************************************************/
	/**
     * Obtiene la hora actual de Chile utilizando guiones como separadores.
     * Formato alternativo diseñado para compatibilidad con sistemas de archivos que restringen el uso de ':'.
     *
     * @return string Hora actual en formato HH-ii-ss (ej: 18-28-58).
	 *
	 * @example
	 * ```php
	 * $ServerServer->horaActualAlternative(); //devuelve la hora actual con formato 18-28-58
	 * ```
	 *
     */
    public function horaActualAlternative(): string {

        /********************** Si todo esta ok **********************/
        // Sincronización con la hora local de Chile
        date_default_timezone_set('America/Santiago');

        /********************** Retorno datos  **********************/
        // Retorna la hora con separadores de guion
        return date("H-i-s");

    }

    /************************************************************************************************************/
	/**
     * Obtiene el número del día actual del mes en curso.
     * Retorna el día sin ceros iniciales, basándose en la zona horaria de Chile.
     *
     * @return string Día del mes (1 a 31).
	 *
	 * @example
	 * ```php
	 * $ServerServer->diaActual(); //devuelve 1 (para la fecha 2024-07-01)
	 * ```
	 *
     */
    public function diaActual(): string {

        /********************** Si todo esta ok **********************/
        // Configuración regional de horario
        date_default_timezone_set('America/Santiago');

        /********************** Retorno datos  **********************/
        // Extrae el componente del día del mes sin relleno de ceros
        return date("j");

    }

    /************************************************************************************************************/
	/**
     * Obtiene el número de la semana actual del año.
     * Utiliza el estándar ISO-8601 donde las semanas comienzan en lunes.
     *
     * @return string Número de la semana del año (01 a 52/53).
	 *
	 * @example
	 * ```php
	 * $ServerServer->semanaActual(); //devuelve 27 (para la fecha 2024-07-01)
	 * ```
	 *
     */
    public function semanaActual(): string {

        /********************** Si todo esta ok **********************/
        // Sincronización horaria
        date_default_timezone_set('America/Santiago');

        /********************** Retorno datos  **********************/
        // Retorna el número de semana anual
        return date("W");

    }

    /************************************************************************************************************/
	/**
     * Obtiene el número del mes actual.
     * Retorna el valor numérico del mes sin ceros iniciales.
     *
     * @return string Número del mes (1 a 12).
	 *
	 * @example
	 * ```php
	 * $ServerServer->mesActual(); //devuelve 7 (para la fecha 2024-07-01)
	 * ```
	 *
     */
    public function mesActual(): string {

        /********************** Si todo esta ok **********************/
        // Configuración de zona horaria local
        date_default_timezone_set('America/Santiago');

        /********************** Retorno datos  **********************/
        // Extrae el mes actual en formato numérico simple
        return date("n");

    }

    /************************************************************************************************************/
	/**
     * Obtiene el año actual en formato de cuatro dígitos.
     *
     * @return string Año actual (ej: 2026).
	 *
	 * @example
	 * ```php
	 * $ServerServer->anoActual(); //devuelve 2024 (para la fecha 2024-07-01)
	 * ```
	 *
     */
    public function anoActual(): string {

        /********************** Si todo esta ok **********************/
        // Asegura que la fecha base sea la de Chile
        date_default_timezone_set('America/Santiago');

        /********************** Retorno datos  **********************/
        // Retorna el año completo (4 dígitos)
        return date("Y");

    }

    /************************************************************************************************************/
	/**
     * Recupera y normaliza los índices informativos del arreglo global $_SERVER.
     *
     * Extrae una lista predefinida de variables de entorno, cabeceras y rutas del servidor,
     * transformándolas en un objeto para facilitar el acceso orientado a objetos.
	 *
     * @return object Objeto que contiene las claves de $_SERVER solicitadas o un mensaje de error.
	 *
	 * @example
	 * ```php
	 * $ServerServer->indicesServer()->PHP_SELF;
     * $ServerServer->indicesServer()->GATEWAY_INTERFACE;
     * $ServerServer->indicesServer()->SERVER_NAME;
     * $ServerServer->indicesServer()->SERVER_PROTOCOL;
     * $ServerServer->indicesServer()->REQUEST_TIME;
	 * ```
	 *
     */
    public function indicesServer(): object {

        /********************** Si todo esta ok **********************/
        try {
            // Definición de las claves de interés dentro del entorno global de ejecución
            $claves = [
                'PHP_SELF', 'argv', 'argc', 'GATEWAY_INTERFACE', 'SERVER_ADDR', 'SERVER_NAME',
                'SERVER_SOFTWARE', 'SERVER_PROTOCOL', 'REQUEST_METHOD', 'REQUEST_TIME',
                'REQUEST_TIME_FLOAT', 'QUERY_STRING', 'DOCUMENT_ROOT', 'HTTP_ACCEPT',
                'HTTP_ACCEPT_CHARSET', 'HTTP_ACCEPT_ENCODING', 'HTTP_ACCEPT_LANGUAGE',
                'HTTP_CONNECTION', 'HTTP_HOST', 'HTTP_REFERER', 'HTTP_USER_AGENT', 'HTTPS',
                'REMOTE_ADDR', 'REMOTE_HOST', 'REMOTE_PORT', 'REMOTE_USER', 'REDIRECT_REMOTE_USER',
                'SCRIPT_FILENAME', 'SERVER_ADMIN', 'SERVER_PORT', 'SERVER_SIGNATURE',
                'PATH_TRANSLATED', 'SCRIPT_NAME', 'REQUEST_URI', 'PHP_AUTH_DIGEST',
                'PHP_AUTH_USER', 'PHP_AUTH_PW', 'AUTH_TYPE', 'PATH_INFO', 'ORIG_PATH_INFO'
            ];

            $datos = [];

            // Itera sobre las claves definidas para extraer los valores existentes
            foreach ($claves as $clave) {
                // Asigna el valor de $_SERVER si existe, de lo contrario establece null
                $datos[$clave] = array_key_exists($clave, $_SERVER) ? $_SERVER[$clave] : null;
            }

            /********************** Retorno datos  **********************/
            // Casteo del array resultante a objeto estándar
            return (object) $datos;

        } catch (Throwable $e) {
            // Registro del error en el log del sistema en caso de fallo crítico
            error_log("Error al obtener datos del servidor: " . $e->getMessage());
            return (object) ['error' => 'No se pudieron obtener los datos del servidor.'];
        }

    }

}
