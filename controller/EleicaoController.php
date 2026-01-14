<?php

require_once __DIR__ . "/../repos/EleicaoRepository.php";
require_once __DIR__ . "/../repos/CandidatoRepository.php";
require_once __DIR__ . "/../repos/VotoRepository.php";
require_once __DIR__ . "/../model/Eleicao.php";

class EleicaoController {

    private $eleicaoRepository;
    private $candidatoRepository;
    private $votoRepository;

    public function __construct() {
        $this->eleicaoRepository = new EleicaoRepository();
        $this->candidatoRepository = new CandidatoRepository();
        $this->votoRepository = new VotoRepository();
    }

    /**
     * Exibe o formulário de criação de eleição
     */
    public function formularioCriacao() {
        // Apenas admin pode acessar
        $this->requerAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once __DIR__ . "/../view/admin/eleicao_form.php";
            return;
        }
    }

    /**
     * Processa a criação de eleição
     */
    public function criarEleicao() {
        $this->requerAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;
        }

        $titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING);
        $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_STRING);
        $dataInicio = filter_input(INPUT_POST, 'data_inicio', FILTER_SANITIZE_STRING);
        $dataFim = filter_input(INPUT_POST, 'data_fim', FILTER_SANITIZE_STRING);
        $permiteBranco = filter_input(INPUT_POST, 'permite_branco', FILTER_VALIDATE_BOOLEAN);

        if (empty($titulo) || empty($dataInicio) || empty($dataFim)) {
            $_SESSION['flash_error'] = 'Preencha todos os campos obrigatórios.';
            header('Location: /code/cipa-t3/admin/eleicao/criar');
            exit;
        }

        try {
            $eleicao = new Eleicao(
                $titulo,
                $descricao,
                date('Y-m-d H:i:s'),
                $dataInicio,
                $dataFim,
                0, // Inicia inativa
                'Pendente',
                $permiteBranco ?? 1
            );

            $idEleicao = $this->eleicaoRepository->criar($eleicao);

            $_SESSION['flash_success'] = 'Eleição criada com sucesso!';
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;

        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro ao criar eleição: ' . $e->getMessage();
            header('Location: /code/cipa-t3/admin/eleicao/criar');
            exit;
        }
    }

    /**
     * Lista todas as eleições
     */
    public function listarEleicoes() {
        $this->requerAdmin();

        try {
            $eleicoes = $this->eleicaoRepository->listarTodas();
            require_once __DIR__ . "/../view/admin/eleicoes_lista.php";
        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro ao listar eleições: ' . $e->getMessage();
            header('Location: /code/cipa-t3/admin');
            exit;
        }
    }

    /**
     * Exibe detalhes de uma eleição
     */
    public function detalhesEleicao($idEleicao) {
        $this->requerAdmin();

        $idEleicao = filter_var($idEleicao, FILTER_VALIDATE_INT);
        if (!$idEleicao) {
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;
        }

        try {
            $eleicao = $this->eleicaoRepository->buscarPorId($idEleicao);
            if (!$eleicao) {
                $_SESSION['flash_error'] = 'Eleição não encontrada.';
                header('Location: /code/cipa-t3/admin/eleicoes');
                exit;
            }

            // Busca candidatos da eleição
            $candidatos = $this->candidatoRepository->listarPorEleicao($idEleicao);
            
            // Busca votantes
            $votantes = $this->votoRepository->listarVotantesPorEleicao($idEleicao);

            // Busca resultados
            $resultados = $this->votoRepository->getResultados($idEleicao);

            require_once __DIR__ . "/../view/admin/eleicao_detalhes.php";

        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro ao carregar detalhes: ' . $e->getMessage();
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;
        }
    }

    /**
     * Ativa uma eleição
     */
    public function ativarEleicao($idEleicao) {
        $this->requerAdmin();

        $idEleicao = filter_var($idEleicao, FILTER_VALIDATE_INT);
        if (!$idEleicao) {
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;
        }

        try {
            $this->eleicaoRepository->ativar($idEleicao);
            $_SESSION['flash_success'] = 'Eleição ativada com sucesso!';
        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro ao ativar eleição: ' . $e->getMessage();
        }

        header('Location: /code/cipa-t3/admin/eleicoes');
        exit;
    }

    /**
     * Desativa uma eleição
     */
    public function desativarEleicao($idEleicao) {
        $this->requerAdmin();

        $idEleicao = filter_var($idEleicao, FILTER_VALIDATE_INT);
        if (!$idEleicao) {
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;
        }

        try {
            $this->eleicaoRepository->desativar($idEleicao);
            $_SESSION['flash_success'] = 'Eleição desativada com sucesso!';
        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro ao desativar eleição: ' . $e->getMessage();
        }

        header('Location: /code/cipa-t3/admin/eleicoes');
        exit;
    }

    /**
     * Exclui uma eleição
     */
    public function excluirEleicao($idEleicao) {
        $this->requerAdmin();

        $idEleicao = filter_var($idEleicao, FILTER_VALIDATE_INT);
        if (!$idEleicao) {
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;
        }

        try {
            $eleicao = $this->eleicaoRepository->buscarPorId($idEleicao);
            if (!$eleicao) {
                $_SESSION['flash_error'] = 'Eleição não encontrada.';
                header('Location: /code/cipa-t3/admin/eleicoes');
                exit;
            }

            // Verifica se há votos registrados
            $totalVotos = $this->votoRepository->contarVotosPorEleicao($idEleicao);
            if ($totalVotos > 0) {
                $_SESSION['flash_error'] = 'Não é possível excluir uma eleição que já possui votos.';
                header('Location: /code/cipa-t3/admin/eleicoes');
                exit;
            }

            $this->eleicaoRepository->excluir($idEleicao);
            $_SESSION['flash_success'] = 'Eleição excluída com sucesso!';

        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro ao excluir eleição: ' . $e->getMessage();
        }

        header('Location: /code/cipa-t3/admin/eleicoes');
        exit;
    }

    /**
     * Exibe resultados da eleição
     */
    public function resultadosEleicao($idEleicao) {
        $this->requerAdmin();

        $idEleicao = filter_var($idEleicao, FILTER_VALIDATE_INT);
        if (!$idEleicao) {
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;
        }

        try {
            $eleicao = $this->eleicaoRepository->buscarPorId($idEleicao);
            if (!$eleicao) {
                $_SESSION['flash_error'] = 'Eleição não encontrada.';
                header('Location: /code/cipa-t3/admin/eleicoes');
                exit;
            }

            $resultados = $this->votoRepository->getResultados($idEleicao);
            $votantes = $this->votoRepository->listarVotantesPorEleicao($idEleicao);

            require_once __DIR__ . "/../view/admin/eleicao_resultados.php";

        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro ao carregar resultados: ' . $e->getMessage();
            header('Location: /code/cipa-t3/admin/eleicoes');
            exit;
        }
    }

    /**
     * Métodos auxiliares
     */
    private function requerAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['usuario_id']) || !$_SESSION['usuario_adm']) {
            header('Location: /code/cipa-t3/login');
            exit;
        }
    }
}
