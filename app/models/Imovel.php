<?php
require_once __DIR__ . '/../../config/db.php';

class Imovel {

    public static function create($data){
        global $pdo;
        $sql = $pdo->prepare("INSERT INTO imoveis 
        (titulo,descricao,tipo,finalidade,preco,cidade,imagem) 
        VALUES (?,?,?,?,?,?,?)");
        return $sql->execute($data);
    }

    public static function all(){
        global $pdo;
        return $pdo->query("SELECT * FROM imoveis ORDER BY id DESC")->fetchAll();
    }

    public static function find($id){
        global $pdo;
        $sql = $pdo->prepare("SELECT * FROM imoveis WHERE id=?");
        $sql->execute([$id]);
        return $sql->fetch();
    }

    public static function update($id,$data){
        global $pdo;
        $sql = $pdo->prepare("UPDATE imoveis SET 
            titulo=?, descricao=?, tipo=?, finalidade=?, preco=?, cidade=? 
            WHERE id=?");
        return $sql->execute([...$data,$id]);
    }

    public static function delete($id){
        global $pdo;
        $sql = $pdo->prepare("DELETE FROM imoveis WHERE id=?");
        return $sql->execute([$id]);
    }
}