<?php

require_once __DIR__ . '/../model/UserModel.php';
require_once __DIR__ . '/BaseController.php';

class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        parent::__construct(); // ✅ IMPORTANTE: Llama al constructor padre
        $this->userModel = new UserModel();
    }

    public function login($username, $password) {
        // Buscar al usuario por nombre de usuario
        $user = $this->userModel->getUserByUsername($username);

        // Verificar si el usuario y la contraseña son correctos
        if (!$user || !password_verify($password, $user['password'])) {
            throw new Exception("Usuario o contraseña incorrectos.");
        }
        $_date = $this->userModel->getDate();
        $this->setSession('user_id', $user['id']);
        $this->setSession('username', $user['username']);
        $this->setSession('rol_id', $user['rol_id']);
        $this->setSession('nombre', $user['nombre']);
        $this->setSession('status', $user['status']);
        $this->setSession('date', $_date);
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: /login.php");
        exit;
    }
}
?>
