<?php
/**
 * Controlador Administrativo
 * Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../models/Imovel.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Contato.php';

class AdminController {
    private $imovelModel;
    private $userModel;
    private $contatoModel;

    public function __construct() {
        $this->imovelModel = new Imovel();
        $this->userModel = new User();
        $this->contatoModel = new Contato();
    }

    public function dashboard() {
        $stats = [
            'imoveis' => $this->imovelModel->getStats(),
            'usuarios' => [
                'total' => $this->userModel->countAll(),
                'admin' => $this->userModel->countByType('admin'),
                'usuarios' => $this->userModel->countByType('usuario')
            ],
            'contatos' => [
                'nao_lidos' => $this->contatoModel->countUnread(),
                'total' => count($this->contatoModel->getAll())
            ]
        ];

        $recentImoveis = $this->imovelModel->getRecent(5);
        $recentContatos = $this->contatoModel->getUnread();

        return [
            'stats' => $stats,
            'recentImoveis' => $recentImoveis,
            'recentContatos' => $recentContatos
        ];
    }

    public function listarImoveis() {
        return $this->imovelModel->getAll();
    }

    public function verImovel($id) {
        return $this->imovelModel->findById($id);
    }

    public function criarImovel($data, $imagem = null) {
        $required = ['titulo', 'tipo', 'preco', 'endereco', 'bairro', 'cidade', 'estado'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['success' => false, 'message' => "Campo {$field} é obrigatório."];
            }
        }

        $result = $this->imovelModel->create($data, $imagem);

        if ($result) {
            return ['success' => true, 'message' => 'Imóvel criado com sucesso!'];
        }

        return ['success' => false, 'message' => 'Erro ao criar imóvel.'];
    }

    public function atualizarImovel($id, $data, $imagem = null) {
        $imovel = $this->imovelModel->findById($id);
        
        if (!$imovel) {
            return ['success' => false, 'message' => 'Imóvel não encontrado.'];
        }

        $result = $this->imovelModel->update($id, $data, $imagem);

        if ($result) {
            return ['success' => true, 'message' => 'Imóvel atualizado com sucesso!'];
        }

        return ['success' => false, 'message' => 'Erro ao atualizar imóvel.'];
    }

    public function excluirImovel($id) {
        $imovel = $this->imovelModel->findById($id);
        
        if (!$imovel) {
            return ['success' => false, 'message' => 'Imóvel não encontrado.'];
        }

        if ($this->imovelModel->delete($id)) {
            if ($imovel['imagem'] && file_exists(__DIR__ . '/../../public/uploads/' . $imovel['imagem'])) {
                unlink(__DIR__ . '/../../public/uploads/' . $imovel['imagem']);
            }
            return ['success' => true, 'message' => 'Imóvel excluído com sucesso!'];
        }

        return ['success' => false, 'message' => 'Erro ao excluir imóvel.'];
    }

    public function listarUsuarios() {
        return $this->userModel->getAll();
    }

    public function verUsuario($id) {
        return $this->userModel->findById($id);
    }

    public function criarUsuario($data) {
        $required = ['nome', 'email', 'senha'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['success' => false, 'message' => "Campo {$field} é obrigatório."];
            }
        }

        $existing = $this->userModel->findByEmail($data['email']);
        if ($existing) {
            return ['success' => false, 'message' => 'E-mail já cadastrado.'];
        }

        if ($this->userModel->create($data)) {
            return ['success' => true, 'message' => 'Usuário criado com sucesso!'];
        }

        return ['success' => false, 'message' => 'Erro ao criar usuário.'];
    }

    public function atualizarUsuario($id, $data) {
        $user = $this->userModel->findById($id);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Usuário não encontrado.'];
        }

        if ($this->userModel->update($id, $data)) {
            return ['success' => true, 'message' => 'Usuário atualizado com sucesso!'];
        }

        return ['success' => false, 'message' => 'Erro ao atualizar usuário.'];
    }

    public function excluirUsuario($id) {
        $user = $this->userModel->findById($id);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Usuário não encontrado.'];
        }

        if ($user['tipo'] === 'admin' && $this->userModel->countByType('admin') <= 1) {
            return ['success' => false, 'message' => 'Não é possível excluir o último administrador.'];
        }

        if ($this->userModel->delete($id)) {
            return ['success' => true, 'message' => 'Usuário excluído com sucesso!'];
        }

        return ['success' => false, 'message' => 'Erro ao excluir usuário.'];
    }

    public function listarContatos() {
        return $this->contatoModel->getAll();
    }

    public function verContato($id) {
        $this->contatoModel->markAsRead($id);
        return $this->contatoModel->findById($id);
    }

    public function excluirContato($id) {
        if ($this->contatoModel->delete($id)) {
            return ['success' => true, 'message' => 'Mensagem excluída com sucesso!'];
        }
        return ['success' => false, 'message' => 'Erro ao excluir mensagem.'];
    }

    public function getContatosNaoLidos() {
        return $this->contatoModel->getUnread();
    }

    public function atualizarStatusImovel($id, $status) {
        $statusesValidos = ['disponivel', 'vendido', 'alugado'];
        
        if (!in_array($status, $statusesValidos)) {
            return ['success' => false, 'message' => 'Status inválido.'];
        }

        if ($this->imovelModel->updateStatus($id, $status)) {
            return ['success' => true, 'message' => 'Status atualizado com sucesso!'];
        }

        return ['success' => false, 'message' => 'Erro ao atualizar status.'];
    }
}
?>
