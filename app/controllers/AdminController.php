<?php
session_start();
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../models/Imovel.php';

class AdminController {

    public function login(){
        require_once __DIR__ . '/../views/admin/login.php';
    }

    public function auth(){
        global $pdo;
        $email = $_POST['email'];
        $senha = md5($_POST['senha']);

        $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email=? AND senha=?");
        $sql->execute([$email,$senha]);

        if($sql->rowCount()){
            $_SESSION['admin'] = $sql->fetch();
            header("Location: ?url=dashboard");
        } else {
            echo "Login inválido";
        }
    }

    private function check(){
        if(!isset($_SESSION['admin'])){
            header("Location: ?url=admin");
            exit;
        }
    }

    public function dashboard(){
        $this->check();
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function cadastrarImovel(){
        $this->check();
        require_once __DIR__ . '/../views/admin/cadastrar_imovel.php';
    }

    public function salvarImovel(){
        $this->check();

        $img = $_FILES['imagem']['name'];
        $tmp = $_FILES['imagem']['tmp_name'];
        move_uploaded_file($tmp, __DIR__ . '/../../public/uploads/'.$img);

        Imovel::create([
            $_POST['titulo'],
            $_POST['descricao'],
            $_POST['tipo'],
            $_POST['finalidade'],
            $_POST['preco'],
            $_POST['cidade'],
            $img
        ]);

        header("Location: ?url=listar-imoveis");
    }

    public function listarImoveis(){
        $this->check();
        $imoveis = Imovel::all();
        require_once __DIR__ . '/../views/admin/listar_imoveis.php';
    }

    public function editarImovel(){
        $this->check();
        $imovel = Imovel::find($_GET['id']);
        require_once __DIR__ . '/../views/admin/editar_imovel.php';
    }

    public function atualizarImovel(){
        $this->check();
        Imovel::update($_POST['id'],[
            $_POST['titulo'],
            $_POST['descricao'],
            $_POST['tipo'],
            $_POST['finalidade'],
            $_POST['preco'],
            $_POST['cidade']
        ]);
        header("Location: ?url=listar-imoveis");
    }

    public function excluirImovel(){
        $this->check();
        Imovel::delete($_GET['id']);
        header("Location: ?url=listar-imoveis");
    }

    public function logout(){
        session_destroy();
        header("Location: ?url=admin");
    }
}