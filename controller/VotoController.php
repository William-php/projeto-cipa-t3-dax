<?php

require_once __DIR__ . "/../repos/VotoRepository.php";
require_once __DIR__ . "/../repos/UsuarioDAO.php";
require_once __DIR__ . "/../repos/EleicaoRepository.php";
require_once __DIR__ . "/../repos/CandidatoRepository.php";

class VotoController {

    private $votoRepository;
    private $usuarioDAO;
    private $eleicaoRepository;
    private $candidatoRepository;

    public function __construct() {
        $this->votoRepository = new VotoRepository();
        $this->usuarioDAO = new UsuarioDAO();
        $this->eleicaoRepository = new EleicaoRepository();
        $this->candidatoRepository = new CandidatoRepository();
    }

    /**
     * Exibe o formulário de identificação para votação
     */
    public function formularioIdentificacao() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once __DIR__ . "/../view/votacao/identificacao.php";
            return;
        }
    }

    /**
     * Processa a identificação do eleitor
     */
    public function identificarEleitor() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /code/cipa-t3/votar');
            exit;
        }

        $cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_STRING);
        $matricula = filter_input(INPUT_POST, 'matricula', FILTER_SANITIZE_STRING);

        if (empty($cpf) || empty($matricula)) {
            $_SESSION['flash_error'] = 'Preencha CPF e Matrícula.';
            header('Location: /code/cipa-t3/votar');
            exit;
        }

        try {
            // Verifica se o usuário existe
            $usuario = $this->usuarioDAO->buscarPorCpfMatricula($cpf, $matricula);
            
            if (!$usuario) {
                $_SESSION['flash_error'] = 'CPF ou Matrícula não encontrados.';
                header('Location: /code/cipa-t3/votar');
                exit;
            }

            // Verifica se há eleição ativa
            $eleicaoAtiva = $this->eleicaoRepository->buscarAtiva();
            if (!$eleicaoAtiva) {
                $_SESSION['flash_error'] = 'Não há eleição ativa no momento.';
                header('Location: /code/cipa-t3/votar');
                exit;
            }

            // Verifica se já votou
            if ($this->votoRepository->verificarSeVotou($usuario->getIdUsuario(), $eleicaoAtiva->getIdEleicao())) {
                $_SESSION['flash_error'] = 'Você já participou desta eleição.';
                header('Location: /code/cipa-t3/votar');
                exit;
            }

            // Gera código de voto se não existir
            if (!$usuario->getCodigoVotoUsuario()) {
                $codigo = $this->usuarioDAO->gerarCodigoVotoUnico();
                $dataExp = date('Y-m-d H:i:s', strtotime('+1 day'));
                $this->usuarioDAO->atualizarCodigoVoto($usuario->getIdUsuario(), $codigo, $dataExp);
                $usuario->codigo_voto_usuario = $codigo;
            }

            // Salva dados na sessão
            $_SESSION['votacao_temp'] = [
                'usuario_id' => $usuario->getIdUsuario(),
                'nome' => $usuario->getNomeUsuario(),
                'sobrenome' => $usuario->getSobrenomeUsuario(),
                'cpf' => $usuario->getCpfUsuario(),
                'matricula' => $usuario->getMatriculaUsuario(),
                'codigo_voto' => $usuario->getCodigoVotoUsuario(),
                'eleicao_id' => $eleicaoAtiva->getIdEleicao(),
                'eleicao_titulo' => $eleicaoAtiva->getTituloEleicao()
            ];

            header('Location: /code/cipa-t3/votar/cedula');
            exit;

        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro: ' . $e->getMessage();
            header('Location: /code/cipa-t3/votar');
            exit;
        }
    }

    /**
     * Exibe a cédula de votação
     */
    public function cedulaVotacao() {
        // Verifica se passou pela identificação
        if (!isset($_SESSION['votacao_temp'])) {
            header('Location: /code/cipa-t3/votar');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $dadosTemp = $_SESSION['votacao_temp'];
            $eleicaoId = $dadosTemp['eleicao_id'];
            
            // Busca candidatos da eleição
            $candidatos = $this->candidatoRepository->listarPorEleicao($eleicaoId);
            
            require_once __DIR__ . "/../view/votacao/cedula.php";
            return;
        }
    }

    /**
     * Processa o voto
     */
    public function registrarVoto() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /code/cipa-t3/votar');
            exit;
        }

        if (!isset($_SESSION['votacao_temp'])) {
            header('Location: /code/cipa-t3/votar');
            exit;
        }

        $dadosTemp = $_SESSION['votacao_temp'];
        $idCandidato = filter_input(INPUT_POST, 'id_candidato', FILTER_VALIDATE_INT);
        $votoBranco = filter_input(INPUT_POST, 'voto_branco', FILTER_VALIDATE_BOOLEAN);

        try {
            // Registra o voto
            if ($votoBranco) {
                $this->votoRepository->registrarVoto($dadosTemp['usuario_id'], $dadosTemp['eleicao_id'], null);
                $tipoVoto = 'Branco';
            } elseif ($idCandidato) {
                $this->votoRepository->registrarVoto($dadosTemp['usuario_id'], $dadosTemp['eleicao_id'], $idCandidato);
                $tipoVoto = 'Candidato';
                
                // Busca nome do candidato para o comprovante
                $candidato = $this->candidatoRepository->buscarPorId($idCandidato);
                $nomeCandidato = $candidato ? $candidato->nome_usuario . ' ' . $candidato->sobrenome_usuario : 'Candidato #' . $idCandidato;
            } else {
                $_SESSION['flash_error'] = 'Selecione uma opção para votar.';
                header('Location: /code/cipa-t3/votar/cedula');
                exit;
            }

            // Salva dados para o comprovante
            $_SESSION['voto_sucesso'] = [
                'nome' => $dadosTemp['nome'],
                'sobrenome' => $dadosTemp['sobrenome_usuario'],
                'cpf' => $dadosTemp['cpf'],
                'eleicao' => $dadosTemp['eleicao_titulo'],
                'data_hora' => date('d/m/Y H:i:s'),
                'tipo_voto' => $tipoVoto,
                'candidato' => $nomeCandidato ?? null
            ];

            // Limpa dados temporários
            unset($_SESSION['votacao_temp']);

            header('Location: /code/cipa-t3/votar/comprovante');
            exit;

        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Erro ao registrar voto: ' . $e->getMessage();
            header('Location: /code/cipa-t3/votar/cedula');
            exit;
        }
    }

    /**
     * Exibe o comprovante de voto
     */
    public function comprovanteVoto() {
        if (!isset($_SESSION['voto_sucesso'])) {
            header('Location: /code/cipa-t3/votar');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $dados = $_SESSION['voto_sucesso'];
            require_once __DIR__ . "/../view/votacao/comprovante.php";
            return;
        }
    }

    /**
     * Valida código de voto (para verificação)
     */
    public function validarCodigoVoto() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['error' => 'Método não permitido']);
            exit;
        }

        $codigo = filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_STRING);

        if (empty($codigo)) {
            echo json_encode(['error' => 'Código não informado']);
            exit;
        }

        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT u.*, e.titulo_eleicao 
                   FROM usuario u 
                   INNER JOIN voto v ON u.id_usuario = v.funcionario_fk 
                   INNER JOIN eleicao e ON v.eleicao_fk = e.id_eleicao 
                   WHERE u.codigo_voto_usuario = ? AND u.data_codigo_expiracao > NOW()";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$codigo]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($resultado) {
                echo json_encode([
                    'success' => true,
                    'nome' => $resultado['nome_usuario'] . ' ' . $resultado['sobrenome_usuario'],
                    'eleicao' => $resultado['titulo_eleicao']
                ]);
            } else {
                echo json_encode(['error' => 'Código inválido ou expirado']);
            }
        } catch (Exception $e) {
            echo json_encode(['error' => 'Erro ao validar código']);
        }
        exit;
    }
}
