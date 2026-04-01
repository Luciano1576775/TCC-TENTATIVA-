<?php
/**
 * Modelo de Usuário
 * Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../../config/db.php';

class User {
    private $db;
    private $table = 'usuarios';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT id, nome, email, tipo, telefone, created_at FROM {$this->table} ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (nome, email, senha, tipo, telefone) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $hashedPassword = password_hash($data['senha'], PASSWORD_DEFAULT);
        
        return $stmt->execute([
            $data['nome'],
            $data['email'],
            $hashedPassword,
            $data['tipo'] ?? 'usuario',
            $data['telefone'] ?? null
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET nome = ?, email = ?, tipo = ?, telefone = ?";
        $params = [$data['nome'], $data['email'], $data['tipo'], $data['telefone'] ?? null];
        
        if (!empty($data['senha'])) {
            $sql .= ", senha = ?";
            $params[] = password_hash($data['senha'], PASSWORD_DEFAULT);
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function login($email, $senha) {
        $user = $this->findByEmail($email);
        
        // CORRIGIDO: Usar password_verify para comparar hashes bcrypt
        if ($user && password_verify($senha, $user['senha'])) {
            return $user;
        }
        
        return false;
    }

    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'];
    }

    public function countByType($tipo) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE tipo = ?");
        $stmt->execute([$tipo]);
        return $stmt->fetch()['total'];
    }
}
?>
