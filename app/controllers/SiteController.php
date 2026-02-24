<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../models/Imovel.php';

class SiteController {

    public function home(){
        $imoveis = Imovel::all();
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/site/home.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    public function imoveis(){
        global $pdo;

        $where = [];
        $params = [];

        if(!empty($_GET['cidade'])){
            $where[] = "cidade=?";
            $params[] = $_GET['cidade'];
        }

        if(!empty($_GET['tipo'])){
            $where[] = "tipo=?";
            $params[] = $_GET['tipo'];
        }

        if(!empty($_GET['finalidade'])){
            $where[] = "finalidade=?";
            $params[] = $_GET['finalidade'];
        }

        $sql = "SELECT * FROM imoveis";
        if($where){
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $imoveis = $stmt->fetchAll();

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/site/imoveis.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    public function detalhe(){
        global $pdo;
        $id = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM imoveis WHERE id=?");
        $stmt->execute([$id]);
        $imovel = $stmt->fetch();

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/site/detalhe.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}