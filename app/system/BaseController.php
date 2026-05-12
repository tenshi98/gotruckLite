<?php
/**
 * Controlador Base (Abstract Controller)
 *
 * Clase abstracta que actúa como base para todos los controladores de la aplicación.
 * Proporciona acceso a dependencias comunes mediante inyección en el constructor,
 * como el objeto Request (petición procesada) y una instancia de conexión a base de datos.
 *
 * Responsabilidades:
 * - Centralizar dependencias compartidas entre controladores.
 * - Facilitar el acceso a la petición HTTP procesada.
 * - Permitir la inyección opcional de una conexión a base de datos.
 */
abstract class BaseController {

    // Instancia de la petición HTTP procesada y sanitizada
    protected $request;

    // Instancia de conexión a base de datos o servicio relacionado
    protected $dbpush;

    /**
     * Constructor general.
     *
     * Inicializa las dependencias principales del controlador:
     * - Request: objeto que contiene los datos de la petición.
     * - dbpush: conexión o servicio de base de datos (opcional).
     *
     * @param Request $request Objeto de la petición ya procesada y sanitizada.
     * @param mixed $dbpush Instancia opcional de conexión a base de datos.
     *
     * @return void No retorna ningún valor.
     *
     * @throws Ninguna excepción es lanzada explícitamente.
     */
    public function __construct(Request $request, $dbpush = null) {

        // Asignar objeto Request a la propiedad protegida
        $this->request = $request;

        // Asignar instancia de base de datos (si fue proporcionada)
        $this->dbpush  = $dbpush;
    }

    /************************************************************************************************************/
    protected function showVista($TypeView, $Vista, $arrData){

        // Se instancian los datos
        $template   = new TemplateRenderer();
        // Se traspasan los datos a la vista
        $template->assign('data', $arrData);
        //Verifico dependiendo del tipo de plantilla necesaria
        switch ($TypeView) {
            //Pagina de las visitas
            case 0:
                $template->templatePath(__DIR__ . '/../templates/guest-header.php');
                $template->templatePath($Vista);
                $template->templatePath(__DIR__ . '/../templates/guest-footer.php');
                break;
            //Pagina de la pagina
            case 1:
                // Se instancian los datos
                $utils          = new Utils();
                $menuConfig     = MenuConfig::lateralMenu_1;
                $softConfig     = Configs::SOFTWARE;
                // Se traspasan los datos a la vista
                $template->assign('utilidades', $utils);
                $template->assign('menuConfig', $menuConfig);
                $template->assign('softConfig', $softConfig);
                // Se imprimen los datos
                $template->templatePath(__DIR__ . '/../templates/user-header.php');
                $template->templatePath($Vista);
                $template->templatePath(__DIR__ . '/../templates/user-footer.php');
                break;
            //Pagina de la impresion normal
            case 2:
                $template->templatePath(__DIR__ . '/../templates/user-printer-header.php');
                $template->templatePath($Vista);
                $template->templatePath(__DIR__ . '/../templates/user-printer-footer.php');
                break;
            //Pagina de error
            case 3:
                $template->templatePath(__DIR__ . '/../templates/error-header.php');
                $template->templatePath($Vista);
                $template->templatePath(__DIR__ . '/../templates/error-footer.php');
                break;
            //Vista de un modal u otro
            case 4:
                $template->templatePath($Vista);
                break;

        }

        // Renderizar y mostrar el contenido
        echo $template->render();


    }
}
