<?php

class principalController extends BaseController {


    public function main() {

        /******************************************/
        //Datos enviados a la pagina
        $arrData = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Principal',
            'PageDescription' => 'Pantalla Principal.',
            'PageAuthor'      => Configs::SOFTWARE["PageAuthor"],
            'PageKeywords'    => Configs::SOFTWARE["PageKeywords"],
        ];

        /******************************************/
        //Se instancia la vista
        $this->showVista(1, __DIR__ . '/../views/principal-main-view.php', $arrData);
    }

    
}
