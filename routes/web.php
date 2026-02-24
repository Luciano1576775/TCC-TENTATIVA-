<?php
$url = $_GET['url'] ?? 'home';

require_once __DIR__ . '/../app/controllers/SiteController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

$site = new SiteController();
$admin = new AdminController();

switch($url){

    # FRONT
    case 'home': $site->home(); break;
    case 'imoveis': $site->imoveis(); break;
    case 'detalhe': $site->detalhe(); break;

    # ADMIN
    case 'admin': $admin->login(); break;
    case 'auth': $admin->auth(); break;
    case 'dashboard': $admin->dashboard(); break;

    case 'cadastrar-imovel': $admin->cadastrarImovel(); break;
    case 'salvar-imovel': $admin->salvarImovel(); break;
    case 'listar-imoveis': $admin->listarImoveis(); break;
    case 'editar-imovel': $admin->editarImovel(); break;
    case 'atualizar-imovel': $admin->atualizarImovel(); break;
    case 'excluir-imovel': $admin->excluirImovel(); break;

    case 'logout': $admin->logout(); break;

    default: echo "Página não encontrada";
}