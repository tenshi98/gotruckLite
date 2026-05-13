<?php

/**
 * Clase user (Mock)
 *
 * Simula el modelo de usuario solicitado por UserAuth,
 * con valores por defecto para evitar errores.
 */
class user {

    // Propiedades accedidas desde UserAuth
    public $id;
    public $name;
    public $lastn;
    public $lastnm;
    public $status;
    public $pass;

    public function __construct() {
        // Inicializar con valores válidos por si acaso
        $this->id     = 1;
        $this->name   = 'MockName';
        $this->lastn  = 'MockLastn';
        $this->lastnm = 'MockLastnm';
        $this->status = 'A'; // 'A' de Activo

        // Obtener la contraseña desde el payload de la request para que el login siempre sea exitoso
        $input = file_get_contents("php://input");
        $data = json_decode($input, true);
        if (isset($data['password'])) {
            $this->pass = md5($data['password']);
        } elseif (isset($_POST['password'])) {
            $this->pass = md5($_POST['password']);
        } else {
            $this->pass = md5('admin'); // fallback
        }
    }

    /**
     * Simula la búsqueda del usuario.
     * Siempre devuelve true.
     *
     * @param mixed $identifier ID o Username del usuario
     * @return bool Siempre true
     */
    public function find($identifier) {
        return true;
    }
}
