<?php
require_once __DIR__ . "/controller/UsuarioController.php";
require_once __DIR__ . "/controller/AuthController.php";
require_once __DIR__ . "/controller/CandidatoController.php";
require_once __DIR__ . "/controller/VotoController.php";
require_once __DIR__ . "/controller/EleicaoController.php";

$usuarioController = new UsuarioController();
$authController = new AuthController();
$candidatoController = new CandidatoController();
$votoController = new VotoController();
$eleicaoController = new EleicaoController();

$url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$requisicao = $_SERVER["REQUEST_METHOD"];

switch ($url) {
    case "/code/cipa-t3/":
        include "./view/home.php";
        break;
    case "/code/cipa-t3/login":
        $authController->login($requisicao);
        break;
    case "/code/cipa-t3/logout":
        $authController->logout();
        break;
    case "/code/cipa-t3/admin":
        $authController->adminDashboard($requisicao);
        break;
    case "/code/cipa-t3/admin/gerar_codigo":
        $authController->gerarCodigoVoto();
        break;
    case "/code/cipa-t3/usuario/cadastro":
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once "./view/usuario/formulario_cadastro.php";
        } else {
            $usuarioController->inserirUsuario($requisicao);
        }
        break;
    case "/code/cipa-t3/usuario/lista":
        $usuarioController->listarTodosUsuario($requisicao);
        break;
    case "/code/cipa-t3/usuario/edita":        
        $usuarioController->atualizarUsuario($requisicao);
        break;
    
    // Rotas de Candidatura
    case "/code/cipa-t3/candidatura":
        require_once "./view/candidatura/formulario_completo.php";
        break;
    case "/code/cipa-t3/candidatura/validar":
        $candidatoController->validarCandidato();
        break;
    case "/code/cipa-t3/candidatura/formulario":
        $candidatoController->formularioCandidatura();
        break;
    case "/code/cipa-t3/candidatura/registrar":
        $candidatoController->registrarCandidatura();
        break;
    case "/code/cipa-t3/candidatura/comprovante":
        $candidatoController->comprovanteCandidatura();
        break;
    
    // Rotas de Votação
    case "/code/cipa-t3/votar":
        $votoController->formularioIdentificacao();
        break;
    case "/code/cipa-t3/votar/identificar":
        $votoController->identificarEleitor();
        break;
    case "/code/cipa-t3/votar/cedula":
        $votoController->cedulaVotacao();
        break;
    case "/code/cipa-t3/votar/registrar":
        $votoController->registrarVoto();
        break;
    case "/code/cipa-t3/votar/comprovante":
        $votoController->comprovanteVoto();
        break;
    case "/code/cipa-t3/votar/validar_codigo":
        $votoController->validarCodigoVoto();
        break;
    
    // Rotas de Eleição (Admin)
    case "/code/cipa-t3/admin/eleicoes":
        $eleicaoController->listarEleicoes();
        break;
    case "/code/cipa-t3/admin/eleicao/criar":
        $eleicaoController->formularioCriacao();
        break;
    case "/code/cipa-t3/admin/eleicao/salvar":
        $eleicaoController->criarEleicao();
        break;
    case strpos($url, "/code/cipa-t3/admin/eleicao/detalhes/") === 0:
        $idEleicao = explode("/", $url)[5];
        $eleicaoController->detalhesEleicao($idEleicao);
        break;
    case strpos($url, "/code/cipa-t3/admin/eleicao/ativar/") === 0:
        $idEleicao = explode("/", $url)[5];
        $eleicaoController->ativarEleicao($idEleicao);
        break;
    case strpos($url, "/code/cipa-t3/admin/eleicao/desativar/") === 0:
        $idEleicao = explode("/", $url)[5];
        $eleicaoController->desativarEleicao($idEleicao);
        break;
    case strpos($url, "/code/cipa-t3/admin/eleicao/excluir/") === 0:
        $idEleicao = explode("/", $url)[5];
        $eleicaoController->excluirEleicao($idEleicao);
        break;
    case strpos($url, "/code/cipa-t3/admin/eleicao/resultados/") === 0:
        $idEleicao = explode("/", $url)[5];
        $eleicaoController->resultadosEleicao($idEleicao);
        break;
    
    default:
        http_response_code(404);
        echo 'Rota não encontrada: ' . htmlspecialchars($url);
        break;
}
