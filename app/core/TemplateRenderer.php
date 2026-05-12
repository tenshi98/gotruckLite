<?php

/**
 * Clase TemplateRenderer
 * * Gestiona la carga de archivos de plantilla, la asignación de variables
 * dinámicas y la generación de contenido HTML procesado mediante el uso
 * de búferes de salida.
 */
class TemplateRenderer{
    /** @var array Rutas de los archivos de plantilla a procesar */
    private $templatePaths = [];
    /** @var array Almacén de datos para ser extraídos en la plantilla */
    private $data = [];

    /**
     * Agrega una ruta de archivo de plantilla y verifica su existencia.
     * @param string $templatePath Ruta relativa o absoluta al archivo.
     * @return string|void Retorna un mensaje de error si el archivo no existe.
     */
    public function templatePath($templatePath){
        // Verifica la integridad de la ruta antes de la asignación
        if (!file_exists($templatePath)) {
            return "Plantilla no encontrada: " . $templatePath;
        }
        $this->templatePaths[] = $templatePath;
    }

    /**
     * Asigna valores al diccionario de datos de la plantilla.
     * @param string $key Nombre de la variable dentro de la plantilla.
     * @param mixed $value Valor asociado a la variable.
     * @return void
     */
    public function assign($key, $value){
        // Inserta o actualiza el par clave-valor en el arreglo interno
        $this->data[$key] = $value;
    }

    /**
     * Procesa las plantillas en el orden que fueron agregadas y retorna el contenido generado.
     * @return string El contenido procesado de las plantillas (HTML/Texto).
     */
    public function render(){
        // Convierte el arreglo asociativo en variables locales individuales
        extract($this->data);

        // Inicia el almacenamiento temporal en memoria de la salida generada
        ob_start();

        // Ejecuta e incluye los archivos de plantilla en orden
        foreach ($this->templatePaths as $path) {
            include $path;
        }

        // Recupera el contenido acumulado en el búfer y finaliza el almacenamiento
        $output = ob_get_clean();

        // Devuelve la cadena final resultante
        return $output;
    }
}
