<?php
/**
 * Modelo de Contato
 * Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../../config/db.php';

class Contato {
    private $db;
    private $table = 'contatos';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (nome, email, telefone, assunto, mensagem, imovel_id) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([
            $data['nome'],
            $data['email'],
            $data['telefone'] ?? null,
            $data['assunto'],
            $data['mensagem'],
            $data['imovel_id'] ?? null
        ]);
    }

    public function getAll() {
        $stmt = $this->db->query("
            SELECT c.*, i.titulo as imovel_titulo 
            FROM {$this->table} c 
            LEFT JOIN imoveis i ON c.imovel_id = i.id 
            ORDER BY c.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getUnread() {
        $stmt = $this->db->query("
            SELECT c.*, i.titulo as imovel_titulo 
            FROM {$this->table} c 
            LEFT JOIN imoveis i ON c.imovel_id = i.id 
            WHERE c.lida = FALSE 
            ORDER BY c.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function markAsRead($id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET lida = TRUE WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function countUnread() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table} WHERE lida = FALSE");
        return $stmt->fetch()['total'];
    }

    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, i.titulo as imovel_titulo 
            FROM {$this->table} c 
            LEFT JOIN imoveis i ON c.imovel_id = i.id 
            WHERE c.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>
