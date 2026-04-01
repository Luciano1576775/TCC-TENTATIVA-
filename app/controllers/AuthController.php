<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
        session_start();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $senha = $_POST['senha'] ?? '';

            if (empty($email) || empty($senha)) {
                return [
                    'success' => false,
                    'message' => 'Preencha todos os campos.'
                ];
            }

            $user = $this->userModel->login($email, $senha);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nome'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_type'] = $user['tipo'];

                // 🔥 CORREÇÃO AQUI (remove dashboard inexistente)
                return [
                    'success' => true,
                    'message' => 'Login realizado com sucesso!',
                    'redirect' => 'index.php'
                ];
            }

            return [
                'success' => false,
                'message' => 'E-mail ou senha incorretos.'
            ];
        }

        return null;
    }

    public function logout() {
        session_destroy();
        header('Location: index.php');
        exit;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public function requireAdmin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
        if (!$this->isAdmin()) {
            header('Location: index.php');
            exit;
        }
    }

    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return $this->userModel->findById($_SESSION['user_id']);
        }
        return null;
    }

    public function register($data) {
        $errors = $this->validateRegisterData($data);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $existingUser = $this->userModel->findByEmail($data['email']);
        if ($existingUser) {
            return ['success' => false, 'errors' => ['email' => 'Este e-mail já está cadastrado.']];
        }

        $result = $this->userModel->create([
            'nome' => $data['nome'],
            'email' => $data['email'],
            'senha' => $data['senha'],
            'tipo' => 'usuario',
            'telefone' => $data['telefone'] ?? null
        ]);

        if ($result) {
            return ['success' => true, 'message' => 'Cadastro realizado com sucesso!'];
        }

        return ['success' => false, 'errors' => ['general' => 'Erro ao realizar cadastro.']];
    }

    private function validateRegisterData($data) {
        $errors = [];

        if (empty($data['nome'])) {
            $errors['nome'] = 'Nome é obrigatório.';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'E-mail é obrigatório.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'E-mail inválido.';
        }

        if (empty($data['senha'])) {
            $errors['senha'] = 'Senha é obrigatória.';
        } elseif (strlen($data['senha']) < 6) {
            $errors['senha'] = 'Senha deve ter no mínimo 6 caracteres.';
        }

        if ($data['senha'] !== $data['confirma_senha']) {
            $errors['confirma_senha'] = 'As senhas não coincidem.';
        }

        return $errors;
    }
}
?>