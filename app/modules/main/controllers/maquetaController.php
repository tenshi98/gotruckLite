<?php

class maquetaController extends BaseController {

    /*******************************************************************/
    public function botones() {

        /******************************************/
        //Datos enviados a la pagina
        $arrData = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Botones',
            'PageDescription' => 'Pantalla Botones.',
            'PageAuthor'      => Configs::SOFTWARE["PageAuthor"],
            'PageKeywords'    => Configs::SOFTWARE["PageKeywords"],
        ];

        /******************************************/
        //Se instancia la vista
        $this->showVista(1, __DIR__ . '/../views/maqueta-botones.php', $arrData);
    }

    /*******************************************************************/
    public function cards() {

        /******************************************/
        //Datos enviados a la pagina
        $arrData = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Cards',
            'PageDescription' => 'Pantalla cards.',
            'PageAuthor'      => Configs::SOFTWARE["PageAuthor"],
            'PageKeywords'    => Configs::SOFTWARE["PageKeywords"],
        ];

        /******************************************/
        //Se instancia la vista
        $this->showVista(1, __DIR__ . '/../views/maqueta-cards.php', $arrData);
    }

    /*******************************************************************/
    public function formularios() {

        /******************************************/
        //Datos enviados a la pagina
        $arrData = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Formularios',
            'PageDescription' => 'Pantalla formularios.',
            'PageAuthor'      => Configs::SOFTWARE["PageAuthor"],
            'PageKeywords'    => Configs::SOFTWARE["PageKeywords"],
        ];

        /******************************************/
        //Se instancia la vista
        $this->showVista(1, __DIR__ . '/../views/maqueta-formularios.php', $arrData);
    }

    /*******************************************************************/
    public function graficos() {

        /******************************************/
        //Datos enviados a la pagina
        $arrData = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Graficos',
            'PageDescription' => 'Pantalla graficos.',
            'PageAuthor'      => Configs::SOFTWARE["PageAuthor"],
            'PageKeywords'    => Configs::SOFTWARE["PageKeywords"],
        ];

        /******************************************/
        //Se instancia la vista
        $this->showVista(1, __DIR__ . '/../views/maqueta-graficos.php', $arrData);
    }

    /*******************************************************************/
    public function iconos() {

        /******************************************/
        //Datos enviados a la pagina
        $arrData = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Iconos',
            'PageDescription' => 'Pantalla iconos.',
            'PageAuthor'      => Configs::SOFTWARE["PageAuthor"],
            'PageKeywords'    => Configs::SOFTWARE["PageKeywords"],
        ];

        /******************************************/
        //Se instancia la vista
        $this->showVista(1, __DIR__ . '/../views/maqueta-iconos.php', $arrData);
    }

    /*******************************************************************/
    public function tablas() {

        /******************************************/
        //Datos enviados a la pagina
        $arrData = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Tablas',
            'PageDescription' => 'Pantalla tablas.',
            'PageAuthor'      => Configs::SOFTWARE["PageAuthor"],
            'PageKeywords'    => Configs::SOFTWARE["PageKeywords"],
        ];

        /******************************************/
        //Se instancia la vista
        $this->showVista(1, __DIR__ . '/../views/maqueta-tablas.php', $arrData);
    }

    /*******************************************************************/
    public function tipografia() {

        /******************************************/
        //Datos enviados a la pagina
        $arrData = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Tipografia',
            'PageDescription' => 'Pantalla tipografia.',
            'PageAuthor'      => Configs::SOFTWARE["PageAuthor"],
            'PageKeywords'    => Configs::SOFTWARE["PageKeywords"],
        ];

        /******************************************/
        //Se instancia la vista
        $this->showVista(1, __DIR__ . '/../views/maqueta-tipografia.php', $arrData);
    }


}
