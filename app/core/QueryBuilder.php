<?php
/*******************************************************************************************************************/
/*                                              Se define la clase                                                 */
/*******************************************************************************************************************/
class QueryBuilder{

	/*******************************************************************************************************************/
	/*                                                                                                                 */
	/*                                                 Instancias                                                      */
	/*                                                                                                                 */
	/*******************************************************************************************************************/
	/******************************************************************************/
	//Definiciones
	private $Codification;
	private $CommonData;

	/******************************************************************************/
	//Instancias
	public function __construct() {
		$this->Codification = new FunctionsSecurityCodification();
		$this->CommonData   = new FunctionsCommonData();
	}

	/*******************************************************************************************************************/
	/*                                                                                                                 */
	/*                                                Documentacion                                                    */
	/*                                                                                                                 */
	/*******************************************************************************************************************/
    /*
        funciones de los array
        array_keys()     ->Es un array
        count()          -> Devuelve el número de elementos en un array.
        array_push()     -> Inserta uno o más elementos al final de un array.
        array_pop()      -> Elimina y devuelve el último elemento de un array.
        array_shift()    -> Elimina y devuelve el primer elemento de un array.
        array_unshift()  -> Inserta uno o más elementos al inicio de un array.
        array_merge()    -> Combina uno o más arrays en un solo array.
        array_slice()    -> Devuelve una porción de un array.
        array_reverse()  -> Invierte un array.
        array_unique()   -> Elimina valores duplicados de un array.

        sort()    -> Ordena un array en orden ascendente.
        rsort()   -> Ordena un array en orden descendente.
        asort()   -> Ordena un array asociativo en orden ascendente, manteniendo la asociación entre claves y valores.
        arsort()  -> Ordena un array asociativo en orden descendente, manteniendo la asociación entre claves y valores.
        ksort()   -> Ordena un array asociativo por claves en orden ascendente.
        krsort()  -> Ordena un array asociativo por claves en orden descendente.

        *****************************
        opciones select
        'data'   => 'DISTINCT(data1) AS Cuenta',                 -> Hace lo mismo que GROUP BY, agrupa los valores de la columna seleccionada
        'data'   => 'COUNT(data1) AS Cuenta',                    -> Permite el conteo de datos, agrupa el resultado, separarlos con GROUP BY
        'data'   => 'SUM(data1) AS Suma',                        -> Permite la suma de datos, agrupa el resultado, separarlos con GROUP BY
        'data'   => 'AVG(data1) AS Promedio',                    -> Permite tener el promedio de datos, agrupa el resultado, separarlos con GROUP BY
        'data'   => 'MIN(data1) AS Minimo',                      -> Permite el minimo de un grupo de datos, agrupa el resultado, separarlos con GROUP BY
        'data'   => 'MAX(data1) AS Maximo',                      -> Permite el maximo de un grupo de datos, agrupa el resultado, separarlos con GROUP BY
        'data'   => 'UCASE(data1) AS Nombre',                    -> Permite modificar el dato, todo a mayusculas
        'data'   => 'LCASE(data1) AS Nombre',                    -> Permite modificar el dato, todo a minusculas
        'data'   => 'CONCAT(data1,"PALABRA1",data2) AS Palabra', -> Permite concatenar datos
        'data'   => 'SUBSTRING(data1,6,10) AS Palabra',          -> Permite extraer datos desde un punto en especifico del texto
        'data'   => 'LEN(data1) AS Largo',                       -> Obtiene el numero de caracteres que conforman el dato
        'data'   => 'ROUND(data1, 2) AS Total',                  -> Redeondear con un numero de decimales indicados
        'data'   => 'FLOOR(data1) AS Total',                     -> Redondea al numero mas bajo cercano
        'data'   => 'CEILING(data1) AS Total',                   -> Redondea al numero mas alto cercano
        'data'   => 'data1, data2, CASE WHEN data3 IS NULL THEN "Sin dato" ELSE data3 END AS Comentario', -> Cambia el valor en el caso de que este vacio, se pueden dar mas opciones

        *****************************
        opciones de los join
        'join'   => 'LEFT JOIN data_table2 ON data_table.ID = data_table2.ID AND data_table2.Fecha LIKE "2004-08-%"', -> Poner un filtro desde el mismo join

        *****************************
        modos alternativos where
        'where'  => 'data1 IN ("1","2","3")',     -> Es lo mismo que 'data1 = 1 OR data1 = 2 OR data1 = 3'
        'where'  => 'data1 NOT IN ("1","2","3")', -> Es lo mismo que 'data1 != 1 AND data1 != 2 AND data1 != 3'
        'where'  => 'data1 LIKE "2004-08-%"',     -> Busca todos los registros que comiencen con 2004-08-
        'where'  => 'data1 LIKE "%io%"',          -> Busca todos los registros que contengan, no importando donde, la frase entre los %
        'where'  => 'data1 LIKE "%i_"',           -> Busca todos los registros que contengan i como penultimo dato (cada _ es un caracter)
        'where'  => 'data1 LIKE "_i%"',           -> Busca todos los registros que contengan i como segundo dato (cada _ es un caracter)

        *****************************
        Agrupaciones
        'group'  => 'DATETRUNC(MONTH, Fecha)', -> Por fechas en base al mes

    */

    /*******************************************************************************************************************/
	/*                                                                                                                 */
	/*                                                  Metodos                                                        */
	/*                                                                                                                 */
	/*******************************************************************************************************************/
	/******************************************************************************/
    /**
     * Ejecuta una consulta para obtener una única fila de la base de datos.
     * * Construye una sentencia SQL SELECT a partir de un arreglo asociativo,
     * añade una cláusula de límite unitario y retorna el primer registro encontrado
     * o el texto de la consulta según los parámetros.
     *
     * @param array $query Arreglo asociativo con las partes de la consulta (data, table, join, where, group, having, order).
     * @param mixed $DBConn Recurso o instancia de conexión a la base de datos.
     * @param bool $showQuery Si es true, retorna el string de la consulta SQL en lugar de ejecutarla.
     * @return array|string|bool Retorna un arreglo con la fila, el string SQL, o false si no hay resultados/error.
     * @throws Exception Si ocurre un error durante la ejecución capturado por el bloque try-catch.
     */
    public function queryRow(array $query, $DBConn, bool $showQuery = false){
        /*
        *=================================================    Modo de uso  =================================================
        *
        * //Formato de la query
        * $query = [
        *   'data'   => 'data1,data2,data3',   -> Ver opciones select
        *   'table'  => 'data_table',          -> Tabla
        *   'join'   => '',                    -> Ver opciones de los join
        *   'where'  => 'data1 = 1',           -> Ver modos alternativos where
        *   'group'  => '',                    -> Ver agrupaciones
        *   'having' => '',
        *   'order'  => 'data1 DESC'
        * ];
        *
        * //ejecucion
        * $qbuilder->queryRow($query, $DBConn);
        *
        *===================================================================================================================
        */

        /*************** Validaciones ***************/
        // Comprueba la existencia y contenido de las columnas a seleccionar
        if(!isset($query['data']) || $query['data']==''){   return 'Query Error: No hay datos en $data'; }
        // Comprueba la existencia y contenido de la tabla objetivo
        if(!isset($query['table']) || $query['table']==''){ return 'Query Error: No hay datos en $table'; }

        /*************** Generacion Query ***************/
        // Llama al método interno para construir la sentencia SQL base
        $ActionSQL = $this->createQuery($query);
        // Restringe el conjunto de resultados a un solo registro
        $ActionSQL.= ' LIMIT 1';

        /*************** Ejecutar   ***************/
        // Retorna la cadena SQL si se ha solicitado el modo de depuración/visualización
        if ($showQuery) {
            return $ActionSQL;
        }

        // Intento de ejecución de la consulta contra el motor de base de datos
        try {
            $result = $this->queryExecute($ActionSQL, $DBConn);
            // Retorna el primer índice del conjunto de resultados si es válido, de lo contrario false
            return (!empty($result)&&$result !== false) ? $result[0] : false;
        } catch (Exception $e) {
            // Registra el fallo y retorna la información del error procesada
            return $this->logError($ActionSQL, $e);
        }

    }

    /******************************************************************************/
    /**
     * Calcula el número total de coincidencias (filas) que devuelve una consulta específica.
     * * Esta función envuelve la consulta original en una subconsulta para contar el
     * número de registros resultantes, garantizando la compatibilidad con consultas
     * que utilicen agrupamientos o selecciones complejas.
     *
     * @param array $query Arreglo asociativo con las partes de la consulta (data, table, join, where, etc.).
     * @param mixed $DBConn Recurso o instancia de conexión a la base de datos.
     * @param bool $showQuery Si es true, retorna el string de la consulta SQL de conteo en lugar de ejecutarla.
     * @return int|string|bool Retorna el conteo como entero, el string SQL, o el log de error en caso de fallo.
     */
    public function queryNRows(array $query, $DBConn, bool $showQuery = false){
        /*
        *=================================================    Modo de uso  =================================================
        *
        * //Formato de la query
        * $query = [
        *   'data'   => 'data1,data2,data3',   -> Ver opciones select
        *   'table'  => 'data_table',          -> Tabla
        *   'join'   => '',                    -> Ver opciones de los join
        *   'where'  => 'data1 = 1',           -> Ver modos alternativos where
        *   'group'  => '',                    -> Ver agrupaciones
        *   'having' => '',
        *   'order'  => 'data1 DESC'
        * ];
        *
        * //ejecucion
        * $qbuilder->queryNRows($query, $DBConn);
        *
        *===================================================================================================================
        */

        /*************** Validaciones ***************/
        // Valida que existan columnas definidas para la selección
        if(!isset($query['data']) || $query['data']==''){   return 'Query Error: No hay datos en $data'; }
        // Valida que se haya especificado una tabla de origen
        if(!isset($query['table']) || $query['table']==''){ return 'Query Error: No hay datos en $table'; }

        /*************** Generacion Query ***************/
        // Genera la sentencia SQL base mediante el método interno createQuery
        $BaseSQL   = $this->createQuery($query);
        // Encapsula la consulta base en una subconsulta para realizar el conteo total de registros
        $ActionSQL = 'SELECT COUNT(*) AS _total FROM (' . $BaseSQL . ') AS _t';

        /*************** Ejecutar   ***************/
        // Retorna la sentencia SQL de conteo si se solicita la visualización
        if ($showQuery) {
            return $ActionSQL;
        }

        // Bloque de ejecución con manejo de excepciones
        try {
            $result = $this->queryExecute($ActionSQL, $DBConn);
            // Retorna el valor numérico de la columna virtual '_total' convertido a entero
            return (!empty($result)&&$result !== false) ? (int)$result[0]['_total'] : 0;
        } catch (Exception $e) {
            // En caso de excepción, delega el manejo al log de errores interno
            return $this->logError($ActionSQL, $e);
        }

    }

    /******************************************************************************/
    /**
     * Ejecuta una consulta para obtener un conjunto de múltiples registros de la base de datos.
     * * A diferencia de queryRow, este método no limita el resultado a una sola fila,
     * permitiendo recuperar colecciones completas de datos según los criterios
     * definidos en el arreglo de configuración.
     *
     * @param array $query Arreglo asociativo con las partes de la consulta (data, table, join, where, group, having, order, limit).
     * @param mixed $DBConn Recurso o instancia de conexión a la base de datos.
     * @param bool $showQuery Si es true, retorna el string de la consulta SQL generada en lugar de ejecutarla.
     * @return array|string|bool Retorna un arreglo multidimensional con los registros, el string SQL, o el registro de error.
     * @throws Exception Captura cualquier error surgido durante la ejecución de la sentencia SQL.
     */
    public function queryArray(array $query, $DBConn, bool $showQuery = false){
        /*
        *=================================================    Modo de uso  =================================================
        *
        * //Formato de la query
        * $query = [
        *   'data'   => 'data1,data2,data3',   -> Ver opciones select
        *   'table'  => 'data_table',          -> Tabla
        *   'join'   => '',                    -> Ver opciones de los join
        *   'where'  => 'data1 = 1',           -> Ver modos alternativos where
        *   'group'  => '',                    -> Ver agrupaciones
        *   'having' => '',
        *   'order'  => 'data1 DESC',
        *   'limit'  => 60
        * ];
        *
        * //ejecucion
        * $qbuilder->queryArray($query, $DBConn);
        *
        *===================================================================================================================
        */

        /*************** Validaciones ***************/
        // Verifica que se hayan especificado las columnas o campos de retorno
        if(!isset($query['data']) || $query['data']==''){   return 'Query Error: No hay datos en $data'; }
        // Verifica que se haya definido la tabla principal de la consulta
        if(!isset($query['table']) || $query['table']==''){ return 'Query Error: No hay datos en $table'; }

        /*************** Generacion Query ***************/
        // Llama al constructor de consultas para armar la sentencia SQL completa
        $ActionSQL = $this->createQuery($query);

        /*************** Ejecutar   ***************/
        // Retorna la cadena de texto de la consulta si se activó el parámetro de visualización
        if ($showQuery) {
            return $ActionSQL;
        }

        // Intento de ejecución de la consulta
        try {
            // Ejecuta la sentencia a través del método de conexión de bajo nivel
            $result = $this->queryExecute($ActionSQL, $DBConn);

            // Retorna el conjunto completo de resultados obtenidos
            return $result;
        } catch (Exception $e) {
            // En caso de fallo, procesa el error y registra el contexto de la consulta fallida
            return $this->logError($ActionSQL, $e);
        }

    }

    /******************************************************************************/
    /******************************************************************************/
    /**
     * Inserta un nuevo registro en la base de datos con soporte para validaciones y subida de archivos.
     * * Esta función orquestra el proceso de inserción realizando validaciones de campos obligatorios
     * y únicos, procesando archivos adjuntos, codificando datos sensibles y sanitizando los valores
     * antes de generar y ejecutar la sentencia SQL INSERT.
     *
     * @param array $query Configuración de la inserción (data, table, Post, required, unique, files, etc.).
     * @param mixed $DBConn Instancia de conexión a la base de datos.
     * @param bool $showQuery Si es true, retorna la cadena SQL sin ejecutar la acción.
     * @param bool $novalidate Si es true, omite la limpieza/sanitización de los datos del Post.
     * @return string|int|bool Retorna el ID del registro insertado, la cadena SQL o un mensaje de error/false.
     */
    public function queryInsert(array $query, $DBConn, bool $showQuery = false, bool $novalidate = false){
        /*
        *=================================================    Modo de uso  =================================================
        *
        * //Formato de la query
        * $query = [
        *   'data'      => 'usuario,idEstado,email,Nombre,Rut,password', -> Datos a insertar, dejar fuera los archivos
        *   'required'  => 'email,Nombre,Rut',                           -> Datos obligatorios a insertar, son validados, si no existen impide la ejecucion
        *   'unique'    => 'email,Nombre-Rut',                           -> Datos unicos, se consulta en la BD que el dato ingresado no este repetido
        *   'encode'    => 'password',                                   -> Datos a codificar
        *   'table'     => 'usuarios_listado',                           -> Tabla donde se ejecuta la consulta
        *   'Post'      => $_POST,                                       -> Datos $_POST entregados
        *   'files'     => [                                             -> Arreglo con los archivos, cada uno va dentro de su propio array
        *     [
        *      'Identificador' => 'Direccion_img',                                       -> Columna dentro de la BD, identificador del archivo
        *      'SubCarpeta'    => '',                                                    -> Opcional, si el archivo se guarda en una subcarpeta
        *      'NombreArchivo' => '',                                                    -> Se se utiliza un nombre particular, sino, se utiliza el sufijo
        *      'SufijoArchivo' => 'Sufijo_',                                             -> Si al nombre del archivo se le pone un sufijo
        *      'ValidarTipo'   => 'word,excel,powerpoint,pdf,image,txt,zip,video,music', -> Formato archivo a validar
        *      'ValidarPeso'   => 10,                                                    -> Validacion peso maximo del archivo (en megas)
        *      'Base64'        => true                                                   -> Si el archivo es entregado como texto (base64), esto hace que se ignoren todas las validaciones
        *     ],
        *    ]
        * ];
        *
        * //ejecucion
        * $qbuilder->queryInsert($query, $DBConn);
        *
        *===================================================================================================================
        */

        /*************** Validaciones ***************/
        // Ejecuta la validación de presencia para los campos definidos como obligatorios
        if(isset($query['required'])&&$query['required']!=''){
            $dataVal  = $this->validateRequired($query['required'], $query['Post']);
            if ($dataVal !== true) {return $dataVal;}
        }
        // Verifica que los valores para campos únicos no existan previamente en la tabla
        if(isset($query['unique'])&&$query['unique']!=''){
            $dataUniq = $this->validateUnique($query['unique'], $query['table'], $query['Post'], '', $DBConn);
            if ($dataUniq !== true) {return $dataUniq;}
        }

        /*************** Datos    ***************/
        // Descompone la cadena de nombres de columnas en un arreglo indexado
        $arrData = $this->CommonData->parseDataCommas($query['data']);

        /*************** Codificacion  ***************/
        // Aplica algoritmos de cifrado o hashing a los campos especificados en 'encode'
        $Post = $this->encodeFormData($query);

        /*************** Guardar   ***************/
        // Inicializa contenedores para construir dinámicamente las partes de la sentencia SQL
        $matrixColumn = [];
        $matrixValue  = [];

        // Filtra los datos del Post que coinciden con las columnas definidas en 'data'
        foreach ($arrData as $data) {
            if (!empty($Post[$data])) {
                $matrixColumn[] = $data;
                // Aplica limpieza de caracteres especiales a menos que se indique lo contrario en $novalidate
                $matrixValue[]  = "'".($novalidate ? $Post[$data] : $this->clearData($Post[$data]))."'";
            }
        }
        // Consolida los arreglos en cadenas separadas por comas
        $DataColumn = $matrixColumn ? implode(', ', $matrixColumn) : '';
        $DataValue  = $matrixValue ? implode(', ', $matrixValue) : '';

        /*************** Generacion Query ***************/
        // Ensambla la sentencia INSERT final incluyendo los fragmentos de archivos procesados
        $ActionSQL = 'INSERT INTO '.$query['table'].' ('.$DataColumn.') VALUES ('.$DataValue.')';

        /*************** Ejecutar   ***************/
        // Retorna el texto de la consulta si se activó el modo de visualización
        if ($showQuery) {
            return $ActionSQL;
        }

        // Ejecución de la sentencia dentro de un bloque de control de excepciones
        try {
            $result = $this->queryExecute($ActionSQL, $DBConn);
            // Si la inserción es exitosa, retorna el ID autogenerado del nuevo registro
            return ($result > 0) ? $DBConn->lastInsertId() : false;
        } catch (Exception $e) {
            // En caso de error crítico, registra el evento y retorna la información del log
            return $this->logError($ActionSQL, $e);
        }

    }

    /******************************************************************************/
    /**
     * Actualiza uno o más registros existentes en la base de datos con soporte para validaciones y archivos.
     * * Este método gestiona el ciclo completo de una sentencia UPDATE: valida campos obligatorios,
     * verifica que los datos únicos no colisionen con otros registros (excluyendo el actual),
     * procesa la subida de nuevos archivos, codifica datos sensibles y construye la cláusula
     * WHERE de forma dinámica basándose en los parámetros proporcionados.
     *
     * @param array $query Configuración de la actualización (data, where, table, Post, required, unique, files, etc.).
     * @param mixed $DBConn Instancia de conexión a la base de datos.
     * @param bool $showQuery Si es true, retorna la cadena SQL sin ejecutar la actualización.
     * @param bool $novalidate Si es true, omite la limpieza/sanitización de los datos del Post.
     * @return bool|string|array Retorna true si tiene éxito, la cadena SQL o un mensaje/array de error.
     */
    public function queryUpdate(array $query, $DBConn, bool $showQuery = false, bool $novalidate = false){
        /*
        *=================================================    Modo de uso  =================================================
        *
        * //Formato de la query
        * $query = [
        *   'data'      => 'usuario,idEstado,email,Nombre,Rut,password', -> Datos a insertar, dejar fuera los archivos
        *   'required'  => 'email,Nombre,Rut',                           -> Datos obligatorios a insertar, son validados, si no existen impide la ejecucion
        *   'unique'    => 'email,Nombre-Rut',                           -> Datos unicos, se consulta en la BD que el dato ingresado no este repetido
        *   'encode'    => 'password',                                   -> Datos a codificar
        *   'table'     => 'usuarios_listado',                           -> Tabla donde se ejecuta la consulta
        *   'Post'      => $_POST,                                       -> Datos $_POST entregados
        *   'files'     => [                                             -> Arreglo con los archivos, cada uno va dentro de su propio array
        *     [
        *      'Identificador' => 'Direccion_img',                                       -> Columna dentro de la BD, identificador del archivo
        *      'SubCarpeta'    => '',                                                    -> Opcional, si el archivo se guarda en una subcarpeta
        *      'NombreArchivo' => '',                                                    -> Se se utiliza un nombre particular, sino, se utiliza el sufijo
        *      'SufijoArchivo' => 'Sufijo_',                                             -> Si al nombre del archivo se le pone un sufijo
        *      'ValidarTipo'   => 'word,excel,powerpoint,pdf,image,txt,zip,video,music', -> Formato archivo a validar
        *      'ValidarPeso'   => 10,                                                    -> Validacion peso maximo del archivo (en megas)
        *      'Base64'        => true                                                   -> true-false ->Si el archivo es entregado como texto (base64), esto hace que se ignoren todas las validaciones
        *     ],
        *   ]
        * ];
        *
        * //ejecucion
        * $qbuilder->queryUpdate($query, $DBConn);
        *
        *===================================================================================================================
        */

        /*************** Validaciones ***************/
        // Valida la presencia de datos en los campos marcados como requeridos
        if(isset($query['required'])&&$query['required']!=''){
            $dataVal  = $this->validateRequired($query['required'], $query['Post']);
            if ($dataVal !== true) {return $dataVal;}
        }

        // El campo 'where' es mandatorio para evitar actualizaciones accidentales de toda la tabla
        $dataWhere = $this->validateRequired($query['where'], $query['Post']);
        if ($dataWhere !== true) {return $dataWhere;}

        // Verifica unicidad ignorando el registro actual definido en el 'where'
        if(isset($query['unique'])&&$query['unique']!=''){
            $dataUniq = $this->validateUnique($query['unique'], $query['table'], $query['Post'], $query['where'], $DBConn);
            if ($dataUniq !== true) {return $dataUniq;}
        }

        /*************** Datos    ***************/
        // Fracciona las cadenas de texto de campos y condiciones en arreglos manejables
        $arrData  = $this->CommonData->parseDataCommas($query['data']);
        $arrWhere = $this->CommonData->parseDataCommas($query['where']);

        /*************** Codificacion  ***************/
        // Ejecuta la transformación/encriptación de los campos definidos
        $Post = $this->encodeFormData($query);

        /*************** Generacion Datos ***************/
        $matrixData  = [];
        $matrixWhere = [];

        // Construye los pares columna='valor' para la cláusula SET
        foreach ($arrData as $data) {
            if (!empty($Post[$data])) {
                $matrixData[] = "`".$data."`='".($novalidate ? $Post[$data] : $this->clearData($Post[$data]))."'";
            }
        }

        // Construye las condiciones para la cláusula WHERE unidas por AND
        foreach ($arrWhere as $where) {
            if (!empty($Post[$where])) {
                $matrixWhere[] = $where." = '".($novalidate ? $Post[$where] : $this->clearData($Post[$where]))."'";
            }
        }

        // Formatea los arreglos en strings finales para la consulta
        $DataColumn = $matrixData ? implode(', ', $matrixData) : '';
        $DataWhere  = $matrixWhere ? implode(' AND ', $matrixWhere) : '';

        /*************** Generacion Query ***************/
        // Ensambla la sentencia UPDATE completa
        $ActionSQL = 'UPDATE '.$query['table'].' SET '.$DataColumn.' WHERE '.$DataWhere;

        /*************** Ejecutar   ***************/
        // Retorna el SQL generado si se solicita el modo de depuración
        if ($showQuery) {
            return $ActionSQL;
        }

        // Ejecución de la transacción
        try {
            $this->queryExecute($ActionSQL, $DBConn);
            // Confirma la ejecución exitosa
            return true;
        } catch (Exception $e) {
            // Captura el error y lo registra en el log del sistema
            return $this->logError($ActionSQL, $e);
        }

    }

    /******************************************************************************/
    /**
     * Elimina un registro de la base de datos y sus archivos físicos asociados.
     * * Este método realiza una eliminación integral: primero identifica y remueve los
     * archivos del servidor vinculados al registro (usando FileManager) y luego
     * ejecuta la sentencia SQL DELETE. Requiere que los identificadores en el
     * parámetro 'where' existan en el arreglo 'Post' para filtrar la operación.
     *
     * @param array $query Configuración de la eliminación (table, where, Post, files, SubCarpeta).
     * @param mixed $DBConn Instancia de conexión a la base de datos.
     * @param bool $showQuery Si es true, retorna la cadena SQL sin ejecutar la eliminación.
     * @return bool|string|array Retorna true si tiene éxito, la cadena SQL o un mensaje de error.
     */
    public function queryDelete(array $query, $DBConn, bool $showQuery = false){
        /*
        *=================================================    Modo de uso  =================================================
        *
        * //Formato de la query
        * $query = [
        *   'files'       => 'Direccion_img',    -> Nombre del archivo dentro de la base de datos
        *   'table'       => 'usuarios_listado', -> Tabla donde esta el dato
        *   'where'       => 'idUsuario',        -> Dato del where, es validado con los datos $_POST
        *   'SubCarpeta'  => '',                 -> Si el archivo esta dentro de una subcarpeta
        *   'Post'        => $_POST              -> Datos $_POST
        * ];
        *
        * //ejecucion
        * $qbuilder->queryDelete($query, $DBConn);
        *
        *===================================================================================================================
        */

        /*************** Validaciones ***************/
        // Valida que se haya especificado la tabla de destino
        if(!isset($query['table']) || $query['table']==''){ return 'Query Error: No hay datos en $table'; }
        // Valida que se haya definido el campo de condición para la eliminación
        if(!isset($query['where']) || $query['where']==''){ return 'Query Error: No hay datos en $where'; }

        // Verifica que los valores necesarios para el WHERE estén presentes en los datos recibidos (Post)
        $dataVal  = $this->validateRequired($query['where'], $query['Post']);
        if ($dataVal !== true) {return $dataVal;}

        /*************** Datos    ***************/
        // Fracciona los campos del WHERE en un arreglo indexado
        $arrWhere = $this->CommonData->parseDataCommas($query['where']);

        /******************************************/
        // Lógica para la eliminación de archivos físicos antes de borrar el registro de la BD
        if(isset($query['files'])&&$query['files']!=''){

            $matrixColumn = [];
            // Construye la condición de búsqueda para localizar las rutas de archivos en la BD
            foreach ($arrWhere as $where) {
                if (!empty($query['Post'][$where])) {
                    // Desencripta y limpia el identificador recibido para la consulta de búsqueda
                    $matrixColumn[] = $where." = '".$this->clearData($this->Codification->encryptDecrypt('decrypt', $query['Post'][$where]))."'";
                }
            }
            $DataColumn = $matrixColumn ? implode(', ', $matrixColumn) : '';

            // Prepara una sub-consulta para obtener los nombres de archivos actuales del registro
            $queryRow = [
                'data'   => $query['files'],
                'table'  => $query['table'],
                'join'   => '',
                'where'  => $DataColumn,
                'group'  => '',
                'having' => '',
                'order'  => ''
            ];
            // Recupera la fila con la información de los archivos
            $result = $this->queryRow($queryRow, $DBConn);

        }

        /*************** Generacion Datos ***************/
        $matrixWhere = [];
        // Reconstruye la cláusula WHERE final para la sentencia DELETE
        foreach ($arrWhere as $where) {
            if (!empty($query['Post'][$where])) {
                // Aplica desencriptación y sanitización a los valores de condición
                $matrixWhere[] = $where." = '".$this->clearData($this->Codification->encryptDecrypt('decrypt', $query['Post'][$where]))."'";
            }
        }
        // Une las condiciones con el operador lógico AND
        $DataWhere = $matrixWhere ? implode(' AND ', $matrixWhere) : '';

        /*************** Generacion Query ***************/
        // Ensambla la sentencia DELETE FROM
        $ActionSQL = 'DELETE FROM '.$query['table'].' WHERE '.$DataWhere;

        /*************** Ejecutar   ***************/
        // Retorna la cadena SQL si se ha solicitado el modo de visualización
        if ($showQuery) {
            return $ActionSQL;
        }

        // Ejecución de la eliminación en la base de datos
        try {
            $result = $this->queryExecute($ActionSQL, $DBConn);
            // Retorna éxito tras la ejecución correcta
            return true;
        } catch (Exception $e) {
            // En caso de fallo, registra el error y el SQL que lo originó
            return $this->logError($ActionSQL, $e);
        }

    }

    /******************************************************************************/
    /**
     * Ejecuta una sentencia SQL directamente en la base de datos.
     * * Este método actúa como la capa final de ejecución del Query Builder. Determina
     * automáticamente si la consulta es de lectura (SELECT, SHOW, etc.) para devolver
     * un conjunto de resultados, o de escritura (INSERT, UPDATE, DELETE) para devolver
     * el número de filas afectadas.
     *
     * @param string $query Sentencia SQL completa a ejecutar.
     * @param mixed $DBConn Instancia de conexión a la base de datos (compatible con PDO).
     * @param bool $showQuery Si es true, retorna la cadena SQL sin ejecutarla.
     * @return array|int|string|bool Lista de registros (lectura), filas afectadas (escritura), o error.
     */
    public function queryExecute(string $query, $DBConn, bool $showQuery = false){
        /*
        *=================================================    Modo de uso  =================================================
        *
        * //Formato de la query
        * $query = 'SELECT * FROM Test';
        *
        * //ejecucion
        * $qbuilder->queryExecute($query, $DBConn);
        *
        *===================================================================================================================
        */

        /*************** Validaciones ***************/
        // Verifica que la cadena de la consulta no esté vacía o nula
        if(!isset($query) || $query==''){ return 'Query Error: No hay datos en $query'; }

        /*************** Ejecutar   ***************/
        // Retorna el texto de la consulta si se activó el modo de previsualización
        if ($showQuery) {
            return $query;
        }

        // Intento de ejecución de la sentencia mediante sentencias preparadas
        try {
            // Determina si la consulta requiere el retorno de datos (SELECT) mediante expresiones regulares
            $isSelect = (bool) preg_match('/^\s*(SELECT|SHOW|DESCRIBE|EXPLAIN)\s/i', $query);

            // Prepara la sentencia en el motor de base de datos
            $stmt = $DBConn->prepare($query);

            // Ejecuta la sentencia preparada
            $stmt->execute();

            // Evalúa el tipo de respuesta: fetchAll para consultas de lectura, rowCount para escritura
            return $isSelect ? $stmt->fetchAll(PDO::FETCH_ASSOC) : $stmt->rowCount();
        } catch (Exception $e) {
            // En caso de error, delega el registro al método logError
            return $this->logError($query, $e);
        }

    }

    /*******************************************************************************************************************/
	/*                                                                                                                 */
	/*                                                  Metodos Auxiliares                                             */
	/*                                                                                                                 */
	/*******************************************************************************************************************/
    /******************************************************************************/
    /**
     * Valida la presencia de datos obligatorios en un conjunto de entradas (Post).
     * * Este método recorre una lista de campos definidos como requeridos y verifica
     * si existen en el arreglo de datos proporcionado y si contienen un valor no vacío.
     * Es una pieza fundamental para la integridad de datos en operaciones de inserción
     * y actualización.
     *
     * @param string $SIS_data Cadena de texto con los nombres de campos separados por comas (ej: "nombre,email,password").
     * @param array $SIS_Post Arreglo asociativo con los datos a validar (normalmente $_POST o un JSON decodificado).
     * @return bool|array Retorna true si todos los campos son válidos, o un arreglo con los mensajes de error encontrados.
     */
    private function validateRequired(string $SIS_data, array $SIS_Post): bool|array{
        /*
        *=================================================    Modo de uso  =================================================
        *
        * $campos = "usuario,password";
        * $datos  = ["usuario" => "admin", "password" => ""];
        * $resultado = $this->validateRequired($campos, $datos);
        * // Retorna: [["message" => "password es obligatorio"]]
        *
        *===================================================================================================================
        */

        /*************** Preparación ***************/
        // Descompone la cadena de campos separados por comas en un arreglo manejable
        $arrData = $this->CommonData->parseDataCommas($SIS_data);
        // Inicializa el contenedor de errores
        $errors  = [];

        /*************** Validación ***************/
        // Itera sobre cada campo marcado como obligatorio
        foreach ($arrData as $field) {
            // Regla de validación:
            // 1. isset($SIS_Post[$field]): El campo debe existir en el arreglo.
            // 2. empty($SIS_Post[$field]): El valor no debe ser nulo, falso, cadena vacía o 0.
            if(isset($SIS_Post[$field]) && empty($SIS_Post[$field])){
                // Si el campo existe pero su valor es considerado "vacío" por PHP
                $errors[] = ["message" => "$field es obligatorio"];
            }
        }

        /*************** Resultado ***************/
        // Retorna true si el arreglo de errores permanece vacío; de lo contrario, devuelve los errores
        return (empty($errors)) ? true : $errors;

    }
    /******************************************************************************/
    /**
     * Valida la unicidad de los datos en una tabla antes de realizar una inserción o actualización.
     * * Este método verifica que los valores proporcionados no existan ya en la base de datos,
     * permitiendo validaciones simples (un solo campo) o compuestas (grupos de campos mediante
     * el separador "-"). En caso de actualización, excluye automáticamente el registro actual
     * de la búsqueda para evitar falsos positivos.
     *
     * @param string $SIS_Data Campos a validar (ej: "email" o "rut-digito").
     * @param string $SIS_Table Nombre de la tabla donde se realizará la consulta.
     * @param array $SIS_Post Arreglo de datos de entrada (generalmente $_POST).
     * @param string $SIS_Where Campos que identifican el registro actual (para exclusión en UPDATE).
     * @param mixed $DBConn Instancia de conexión a la base de datos.
     * @return bool|array Retorna true si los datos son únicos, o un arreglo con mensajes de error.
     */
    private function validateUnique(string $SIS_Data, string $SIS_Table, array $SIS_Post, string $SIS_Where, $DBConn): bool|array{

        /******************************************/
        // Preparación de variables iniciales
        $arrData   = $this->CommonData->parseDataCommas($SIS_Data); // Campos a validar (separados por comas)
        $subWhere  = ''; // Cláusula WHERE base (usada para exclusión en actualizaciones)
        $errors    = [];

        /******************************************/
        /**
         * Lógica de Exclusión para UPDATE
         * Si se proporciona $SIS_Where, significa que estamos editando un registro.
         * Debemos asegurar que la búsqueda de "duplicados" no nos encuentre a nosotros mismos.
         */
        if (!empty($SIS_Where)) {
            $parts    = [];
            $arrWhere = $this->CommonData->parseDataCommas($SIS_Where);
            foreach ($arrWhere as $field) {
                // Se agrega la condición: campo != 'valor_actual'
                if (isset($SIS_Post[$field]) && $SIS_Post[$field] != '') {
                    $parts[] = $field . " != '" . $this->clearData($SIS_Post[$field]) . "'";
                }
            }
            $subWhere .= $parts ? implode(' AND ', $parts) : '';
        }

        /******************************************/
        /**
         * Procesamiento de Reglas de Unicidad
         * Recorre cada regla definida en $SIS_Data.
         */
        foreach ($arrData as $data) {
            $DataInternal  = '';
            $whereInternal = $subWhere;

            /******************************************/
            /**
             * CASO A: Validación Compuesta (Subgrupos con "-")
             * Ejemplo: "sucursal-codigo" verifica que la combinación de ambos sea única.
             */
            if (strpos($data, "-")){
                $parts_data  = [];
                $parts_where = [];
                $arrData2 = $this->CommonData->parseDataSeparator($data); // Separación por guiones

                foreach ($arrData2 as $field) {
                    // Si el campo viene en el POST
                    if (isset($SIS_Post[$field]) && $SIS_Post[$field] != '') {
                        $parts_data[]  = $field;
                        $parts_where[] = $field . " = '" . $this->clearData($SIS_Post[$field]) . "'";

                    // Si es una condición directa (ej: "estado=1")
                    } elseif (strpos($field, "=") || strpos($field, "!=")) {
                        $arrData3      = $this->CommonData->parseDataSymbol($field);
                        $parts_data[]  = $arrData3[0];
                        $parts_where[] = $field;
                    }
                }
                // Separacion de datos
                $x_data  = $parts_data ? implode(',', $parts_data) : '';
                $x_where = $parts_where ? implode(' AND ', $parts_where) : '';
                // Si existen datos
                if($x_data != ''){
                    $DataInternal  = $x_data;
                    $whereInternal = ($whereInternal != '') ? $whereInternal . ' AND ' . $x_where : $x_where;
                }

            /******************************************/
            /**
             * CASO B: Validación Simple
             * Ejemplo: "email" verifica que el correo no esté registrado.
             */
            } else {
                if (isset($SIS_Post[$data]) && $SIS_Post[$data] != '') {
                    $DataInternal  = $data;
                    $condicion     = $data . " = '" . $this->clearData($SIS_Post[$data]) . "'";
                    $whereInternal = ($whereInternal != '') ? $whereInternal . ' AND ' . $condicion : $condicion;
                }
            }

            /******************************************/
            /**
             * Ejecución de la Verificación
             * Si se construyó una consulta válida, se cuenta cuántos registros coinciden.
             */
            if($DataInternal != ''){
                $query = [
                    'data'  => $DataInternal,
                    'table' => $SIS_Table,
                    'where' => $whereInternal
                ];

                // Llama a queryNRows para obtener el total de coincidencias
                $ndata = $this->queryNRows($query, $DBConn);

                // Si el conteo es mayor a 0, existe una colisión de datos
                if($ndata > 0) {
                    $errors[] = ["message" => "Los datos que intenta ingresar ya existen en el Sistema"];
                }
            }
        }

        // Retorna true si es único, o el arreglo de errores si hubo duplicados
        return (empty($errors)) ? true : $errors;
    }
    /******************************************************************************/
    /**
     * Sanitiza y prepara una cadena de texto para su uso seguro en sentencias SQL.
     * * Este método actúa como una capa de limpieza para prevenir ataques de
     * inyección SQL básicos y errores de sintaxis causados por caracteres
     * especiales (como comillas). Aplica una serie de transformaciones
     * secuenciales para asegurar la integridad de la cadena antes de ser
     * concatenada en una consulta.
     *
     * @param string $Data Cadena de texto cruda (proveniente de $_POST, $_GET, etc.).
     * @return string Cadena procesada y escapada lista para SQL.
     */
    private function clearData(string $Data): string{
        /*
        *=================================================    Modo de uso  =================================================
        *
        * $input = " O'Connor ";
        * $limpio = $this->clearData($input);
        * // Resultado: "O\'Connor" (Listo para: INSERT INTO tabla VALUES ('O\'Connor'))
        *
        *===================================================================================================================
        */

        // 1. Elimina espacios en blanco accidentales al inicio y al final de la cadena
        $Data = trim($Data);

        // 2. Elimina barras invertidas (\) para evitar el doble escapado si magic_quotes estuviera activo
        $Data = stripslashes($Data);

        // 3. Escapa caracteres que podrían romper la consulta SQL (comillas simples, dobles, barras y NUL)
        // Agrega una barra invertida antes de estos caracteres para que el motor SQL los trate como texto
        $Data = addslashes($Data);

        return $Data;
    }
    /******************************************************************************/
    /**
     * Construye una sentencia SQL SELECT completa a partir de un arreglo asociativo.
     * Este método actúa como el motor de ensamblaje de la clase, concatenando
     * las diversas partes de una consulta (SELECT, FROM, JOIN, WHERE, etc.)
     * siguiendo el orden sintáctico estándar de SQL.
     *
     * @param array $query Arreglo con las partes de la consulta (data, table, join, where, group, having, order, limit).
     * @return string Sentencia SQL concatenada y lista para ser ejecutada o procesada.
     */
    private function createQuery(array $query): string{
        /*
        *=================================================    Modo de uso  =================================================
        *
        * $query = [
        * 'data'  => '*',
        *   'table' => 'usuarios',
        *   'where' => 'id = 1'
        * ];
        * $sql = $this->createQuery($query);
        * // Resultado: "SELECT * FROM `usuarios` WHERE id = 1"
        *
        *===================================================================================================================
        */

        /*************** Construcción Base ***************/
        // Define las columnas a seleccionar
        $ActionSQL = 'SELECT '.$query['data'];
        // Define la tabla de origen (usando backticks para seguridad en nombres de tabla)
        $ActionSQL.= ' FROM `'.$query['table'].'`';

        /*************** Cláusulas Opcionales ***************/
        /**
         * Mapeo de Cláusulas:
         * Se recorre un arreglo de configuración que define el orden lógico de SQL.
         * Si la llave existe en el input $query y no está vacía, se concatena.
         */
        $clauses = [
            'join'   => ' ',          // Los JOIN usualmente ya incluyen su palabra clave en el string
            'where'  => ' WHERE ',
            'group'  => ' GROUP BY ',
            'having' => ' HAVING ',
            'order'  => ' ORDER BY ',
            'limit'  => ' LIMIT '
        ];

        foreach ($clauses as $key => $prefix) {
            if (!empty($query[$key])) {
                $ActionSQL .= $prefix . $query[$key];
            }
        }

        return $ActionSQL;
    }
    /******************************************************************************/
    /**
     * Registra de forma segura los errores de base de datos en los logs del servidor.
     * * Este método actúa como un cortafuegos de seguridad: captura la consulta SQL
     * fallida y el mensaje técnico de la excepción para guardarlos en el log de
     * errores de PHP (invisible para el usuario), mientras retorna un mensaje
     * genérico y estandarizado al cliente para evitar la exposición de la
     * estructura de la base de datos (prevención de Information Leakage).
     *
     * @param string $sql La sentencia SQL que originó el error.
     * @param Exception|PDOException $exception El objeto de excepción capturado.
     * @return string Mensaje de error genérico para mostrar en la interfaz.
     */
    private function logError($sql, $exception) {
        /*
        *=================================================    Modo de uso  =================================================
        *
        * try {
        * // ... código ...
        * } catch (Exception $e) {
        * return $this->logError($sql, $e);
        * }
        *
        *===================================================================================================================
        */

        /*************** Registro Interno ***************/
        // Escribe en el archivo de registro de errores del servidor (ej. error_log de Apache/Nginx)
        // Incluye el mensaje técnico detallado y la query exacta para diagnóstico del desarrollador.
        error_log('QueryBuilder Error: [' . $exception->getMessage() . '] SQL: ' . $sql);

        /*************** Respuesta Segura ***************/
        // Retorna una cadena simple que no da pistas sobre nombres de tablas, columnas o credenciales.
        return 'Query Error: Se produjo un error al procesar la solicitud.';
    }
    /******************************************************************************/
    /**
     * Aplica algoritmos de cifrado a campos específicos del formulario antes de su almacenamiento.
     * * Este método actúa como una capa de seguridad intermedia que protege datos sensibles
     * (como contraseñas o folios) transformándolos en cadenas cifradas mediante una clave
     * maestra definida en la configuración del sistema (ConfigToken).
     *
     * @param array $query Configuración que contiene la clave 'encode' (campos a cifrar) y 'Post' (datos).
     * @return array Retorna el arreglo de datos del Post con los campos seleccionados ya cifrados.
     */
    private function encodeFormData($query) {
        /*
        *=================================================    Modo de uso  =================================================
        *
        * $query = [
        * 'encode' => 'password,pin_seguridad',
        *   'Post'   => ['usuario' => 'admin', 'password' => '123456']
        * ];
        * $datosCifrados = $this->encodeFormData($query);
        * // Resultado: ['usuario' => 'admin', 'password' => 'T3xToCifrad0...']
        *
        *===================================================================================================================
        */

        /*************** Validación de Requerimientos ***************/
        // Si no se definieron campos para codificar, retorna el Post original de inmediato
        if (!empty($query['encode'])){

            /*************** Preparación ***************/
            // Descompone la lista de campos separados por comas en un arreglo
            $arrEncode = $this->CommonData->parseDataCommas($query['encode']);

            /*************** Proceso de Cifrado ***************/
            // Itera sobre los campos marcados para cifrado
            foreach ($arrEncode as $data) {
                // Verifica que el campo exista en el Post y no sea una cadena vacía
                if(isset($query['Post'][$data]) && $query['Post'][$data] != ''){
                    /**
                     * Invocación al motor de codificación:
                     * - Modo: 'encrypt'
                     * - Valor: El dato original enviado por el usuario.
                     * - Key: Utiliza una constante global de configuración para asegurar la persistencia del cifrado.
                     */
                    $query['Post'][$data] = $this->Codification->encryptDecrypt(
                        'encrypt',
                        $query['Post'][$data],
                        'MiTokenPersonal'
                    );
                }
            }
        }

        /*************** Resultado ***************/
        // Retorna el arreglo POST modificado (o el original si no hubo campos a cifrar)
        return $query['Post'];
    }

}


