<?php
/**
 * Modelo de Imóvel
 * Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../../config/db.php';

class Imovel {
    private $db;
    private $table = 'imoveis';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$limit, $offset]);
        } else {
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }

    public function getByTipo($tipo, $limit = null) {
        $sql = "SELECT * FROM {$this->table} WHERE tipo = ? ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$tipo, $limit]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$tipo]);
        }
        return $stmt->fetchAll();
    }

    public function getDestaques($limit = 6) {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE destaque = TRUE AND status = 'disponivel' 
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function search($filtros = []) {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filtros['tipo'])) {
            $sql .= " AND tipo = ?";
            $params[] = $filtros['tipo'];
        }

        if (!empty($filtros['cidade'])) {
            $sql .= " AND cidade LIKE ?";
            $params[] = '%' . $filtros['cidade'] . '%';
        }

        if (!empty($filtros['bairro'])) {
            $sql .= " AND bairro LIKE ?";
            $params[] = '%' . $filtros['bairro'] . '%';
        }

        if (!empty($filtros['preco_min'])) {
            $sql .= " AND preco >= ?";
            $params[] = $filtros['preco_min'];
        }

        if (!empty($filtros['preco_max'])) {
            $sql .= " AND preco <= ?";
            $params[] = $filtros['preco_max'];
        }

        if (!empty($filtros['quartos'])) {
            $sql .= " AND quartos >= ?";
            $params[] = $filtros['quartos'];
        }

        if (!empty($filtros['banheiros'])) {
            $sql .= " AND banheiros >= ?";
            $params[] = $filtros['banheiros'];
        }

        if (!empty($filtros['garagem'])) {
            $sql .= " AND garagem >= ?";
            $params[] = $filtros['garagem'];
        }

        if (!empty($filtros['area_min'])) {
            $sql .= " AND area >= ?";
            $params[] = $filtros['area_min'];
        }

        $sql .= " AND status = 'disponivel' ORDER BY destaque DESC, created_at DESC";

        if (!empty($filtros['limit'])) {
            $sql .= " LIMIT ?";
            $params[] = $filtros['limit'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create($data, $imagem = null) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (
                titulo, tipo, preco, descricao, endereco, bairro, cidade, estado,
                area, quartos, banheiros, garagem, imagem, destaque, usuario_id
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([
            $data['titulo'],
            $data['tipo'],
            str_replace(['.', ','], ['', '.'], $data['preco']),
            $data['descricao'] ?? null,
            $data['endereco'],
            $data['bairro'],
            $data['cidade'],
            $data['estado'],
            $data['area'] ?? null,
            $data['quartos'] ?? 0,
            $data['banheiros'] ?? 0,
            $data['garagem'] ?? 0,
            $imagem,
            isset($data['destaque']) ? 1 : 0,
            $data['usuario_id'] ?? null
        ]);
    }

    public function update($id, $data, $imagem = null) {
        $sql = "UPDATE {$this->table} SET 
            titulo = ?, tipo = ?, preco = ?, descricao = ?, endereco = ?, 
            bairro = ?, cidade = ?, estado = ?, area = ?, quartos = ?, 
            banheiros = ?, garagem = ?, destaque = ?";
        
        $params = [
            $data['titulo'],
            $data['tipo'],
            str_replace(['.', ','], ['', '.'], $data['preco']),
            $data['descricao'] ?? null,
            $data['endereco'],
            $data['bairro'],
            $data['cidade'],
            $data['estado'],
            $data['area'] ?? null,
            $data['quartos'] ?? 0,
            $data['banheiros'] ?? 0,
            $data['garagem'] ?? 0,
            isset($data['destaque']) ? 1 : 0
        ];

        if ($imagem) {
            $sql .= ", imagem = ?";
            $params[] = $imagem;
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

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'];
    }

    public function countByStatus($status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetch()['total'];
    }

    public function countByTipo($tipo) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE tipo = ?");
        $stmt->execute([$tipo]);
        return $stmt->fetch()['total'];
    }

    public function getRecent($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getStats() {
        return [
            'total' => $this->countAll(),
            'disponiveis' => $this->countByStatus('disponivel'),
            'vendas' => $this->countByTipo('venda'),
            'alugueis' => $this->countByTipo('aluguel')
        ];
    }
}
?>
