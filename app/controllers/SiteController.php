<?php
/**
 * Controlador do Site (Área Pública)
 * Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../models/Imovel.php';
require_once __DIR__ . '/../models/Contato.php';

class SiteController {
    private $imovelModel;
    private $contatoModel;

    public function __construct() {
        $this->imovelModel = new Imovel();
        $this->contatoModel = new Contato();
    }

    public function home() {
        $destaques = $this->imovelModel->getDestaques(6);
        $imoveisRecentes = $this->imovelModel->getRecent(8);
        $stats = $this->imovelModel->getStats();

        return [
            'destaques' => $destaques,
            'recentes' => $imoveisRecentes,
            'stats' => $stats
        ];
    }

    public function imoveis($tipo = null) {
        if ($tipo) {
            return $this->imovelModel->getByTipo($tipo);
        }
        return $this->imovelModel->getAll(12);
    }

    public function filtrar($filtros) {
        return $this->imovelModel->search($filtros);
    }

    public function detalhe($id) {
        return $this->imovelModel->findById($id);
    }

    public function enviarContato($data) {
        $required = ['nome', 'email', 'assunto', 'mensagem'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['success' => false, 'message' => "Campo {$field} é obrigatório."];
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'E-mail inválido.'];
        }

        if ($this->contatoModel->create($data)) {
            return ['success' => true, 'message' => 'Mensagem enviada com sucesso! Entraremos em contato em breve.'];
        }

        return ['success' => false, 'message' => 'Erro ao enviar mensagem. Tente novamente.'];
    }

    public function buscar($query) {
        return $this->imovelModel->search([
            'cidade' => $query,
            'limit' => 10
        ]);
    }
}
?>
