<?php
/**
 * Clase Configs
 *
 * Centraliza los valores de configuración utilizados en el sistema.
 * Define constantes relacionadas con seguridad, almacenamiento de logs
 * y limitación de peticiones, junto con métodos de acceso controlado.
 *
 * Responsabilidades:
 * - Proveer una clave secreta para mecanismos de autenticación.
 * - Definir límites operacionales (ej: blacklist de tokens).
 * - Establecer rutas de almacenamiento para archivos de seguridad.
 *
 * Todas las propiedades son constantes, lo que garantiza inmutabilidad
 * durante la ejecución.
 */
class Configs {

  //Datos del Software
  const SOFTWARE = [
    'SoftwareName'    => 'coreEngine',               //Nombre del software
    'SoftwareSlogan'  => 'Software Modular',         //Slogan del software
    'CompanyName'     => 'coreEngine',               //Nombre de la compañia
    'CompanyEmail'    => 'coreEngine@coreEngine.cl', //Email de la compañia
    'CompanyCredits'  => '',                         //Creditos
    'PageAuthor'      => '',
    'PageKeywords'    => '',
    'URL'             => 'http://localhost/gotruckLite/public',      //URL
  ];

  //Configuracion de la aplicacion
  const APP = [
    /***********************************************************************
    * Seguridad
    * auditLoggerPath: Ruta base donde se almacenan los archivos de auditoría
    * rateLimiterFile: Ruta del archivo utilizado para el control de rate limiting
    * rateLimiterMaxAttempts: Número máximo de intentos permitidos
    * rateLimiterWindowSeconds: Ventana de tiempo en segundos
    **********************************************************************/
    'auditLoggerPath'          => __DIR__ . '/../security/',
    'rateLimiterFile'          => __DIR__ . '/../security/rate_limit.json',
    'rateLimiterMaxAttempts'   => 5,
    'rateLimiterWindowSeconds' => 60,

  ];


}
