<?php

require_once __DIR__ . "/../repos/CandidatoRepository.php";
require_once __DIR__ . "/../repos/UsuarioDAO.php";
require_once __DIR__ . "/../repos/EleicaoRepository.php";
require_once __DIR__ . "/../repos/ListaCandidatosRepository.php";
require_once __DIR__ . "/../model/Candidato.php";

class CandidatoController {

    private $candidatoRepository;
    private $usuarioDAO;
    private $eleicaoRepository;
    private $listaCandidatosRepository;

    public function __construct() {
        $this->candidatoRepository = new CandidatoRepository();
        $this->usuarioDAO = new UsuarioDAO();
        $this->eleicaoRepository = new EleicaoRepository();
        $this->listaCandidatosRepository = new ListaCandidatosRepository();
    }

    /**
     * Exibe o formulário de validação para candidatura
     */
    public function formularioValidacao() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once __DIR__ . "/../view/candidatura/validacao.php";
            return;
        }
    }

    /**
     * Processa a validação do CPF e Matrícula
     */
    public function validarCandidato() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $matricula = $_POST['matricula_usuario'] ?? '';
                $cpf = $_POST['cpf_usuario'] ?? '';
                
                if (empty($matricula) || empty($cpf)) {
                    $_SESSION['flash_error'] = 'Preencha todos os campos.';
                    header('Location: /code/cipa-t3/candidatura');
                    exit;
                }
                
                // Verifica se o usuário existe
                $usuario = $this->usuarioDAO->buscarPorCpfMatricula($cpf, $matricula);
                
                if (!$usuario) {
                    $_SESSION['flash_error'] = 'CPF ou Matrícula não encontrados.';
                    header('Location: /code/cipa-t3/candidatura');
                    exit;
                }
                
                // Salva dados na sessão para o próximo passo
                $_SESSION['candidatura_temp'] = [
                    'usuario_id' => $usuario->getIdUsuario(),
                    'nome' => $usuario->getNomeUsuario(),
                    'sobrenome' => $usuario->getSobrenomeUsuario(),
                    'cpf' => $usuario->getCpfUsuario(),
                    'matricula' => $usuario->getMatriculaUsuario()
                ];
                
                // Redireciona para o formulário de candidatura
                header('Location: /code/cipa-t3/candidatura/formulario');
                exit;
                
            } catch (Exception $e) {
                $_SESSION['flash_error'] = 'Erro: ' . $e->getMessage();
                header('Location: /code/cipa-t3/candidatura');
                exit;
            }
        }
    }

    /**
     * Exibe o formulário de candidatura
     */
    public function formularioCandidatura() {
        // Verifica se o usuário foi validado
        if (!isset($_SESSION['candidatura_temp'])) {
            $_SESSION['flash_error'] = 'Você precisa validar seus dados primeiro.';
            header('Location: /code/cipa-t3/candidatura');
            exit;
        }
        
        // Verifica se há eleição ativa
        $eleicaoAtiva = $this->eleicaoRepository->buscarAtiva();
        if (!$eleicaoAtiva) {
            $_SESSION['flash_error'] = 'Não há eleições ativas no momento.';
            header('Location: /code/cipa-t3/');
            exit;
        }
        
        // Verifica se já é candidato
        $candidatoExistente = $this->candidatoRepository->buscarPorFuncionarioEleicao(
            $_SESSION['candidatura_temp']['usuario_id'], 
            $eleicaoAtiva->getIdEleicao()
        );

        if ($candidatoExistente) {
            $_SESSION['flash_error'] = 'Você já é candidato nesta eleição.';
            header('Location: /code/cipa-t3/candidatura');
            exit;
        }
        
        require_once __DIR__ . "/../view/candidatura/formulario.php";
    }

    /**
     * Processa o registro da candidatura
     */
    public function registrarCandidatura() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Verifica se o usuário foi validado
                if (!isset($_SESSION['candidatura_temp'])) {
                    $_SESSION['flash_error'] = 'Sessão expirada. Faça a validação novamente.';
                    header('Location: /code/cipa-t3/candidatura');
                    exit;
                }
                
                $numeroCandidato = $_POST['numero_candidato'] ?? '';
                
                // Validação do número (exatamente 5 dígitos)
                if (!preg_match('/^\d{5}$/', $numeroCandidato)) {
                    $_SESSION['flash_error'] = 'O número deve ter exatamente 5 dígitos.';
                    header('Location: /code/cipa-t3/candidatura/formulario');
                    exit;
                }
                
                // Verifica se há eleição ativa
                $eleicaoAtiva = $this->eleicaoRepository->buscarAtiva();
                if (!$eleicaoAtiva) {
                    $_SESSION['flash_error'] = 'Não há eleições ativas no momento.';
                    header('Location: /code/cipa-t3/');
                    exit;
                }
                
                // Verifica se o número já existe na eleição
                $numeroExistente = $this->candidatoRepository->buscarPorNumeroEleicao(
                    $numeroCandidato, 
                    $eleicaoAtiva->getIdEleicao()
                );
                
                if ($numeroExistente) {
                    $_SESSION['flash_error'] = 'Este número de candidato já está em uso. Escolha outro.';
                    header('Location: /code/cipa-t3/candidatura/formulario');
                    exit;
                }
                
                // Processa upload da foto
                $fotoPath = null;
                if (isset($_FILES['foto_candidato']) && $_FILES['foto_candidato']['error'] === UPLOAD_ERR_OK) {
                    $fotoPath = $this->processarUploadFoto($_FILES['foto_candidato']);
                    if (!$fotoPath) {
                        $_SESSION['flash_error'] = 'Erro no upload da foto.';
                        header('Location: /code/cipa-t3/candidatura/formulario');
                        exit;
                    }
                }
                
                // Cria o candidato
                $candidato = new Candidato(
                    $_SESSION['candidatura_temp']['usuario_id'],
                    $fotoPath,
                    $numeroCandidato,
                    date('Y-m-d H:i:s'),
                    1, // ativo
                    'AGUARDANDO APROVAÇÃO' // status
                );
                
                $candidatoId = $this->candidatoRepository->criar($candidato);
                
                if ($candidatoId) {
                    // Adiciona à eleição
                    $this->listaCandidatosRepository->adicionarCandidatoEleicao(
                        $candidatoId, 
                        $eleicaoAtiva->getIdEleicao()
                    );
                    
                    // Salva dados para o comprovante
                    $_SESSION['candidatura_sucesso'] = [
                        'nome' => $_SESSION['candidatura_temp']['nome'],
                        'sobrenome' => $_SESSION['candidatura_temp']['sobrenome'],
                        'numero' => $numeroCandidato,
                        'eleicao' => $eleicaoAtiva->getTituloEleicao(),
                        'data' => date('d/m/Y H:i:s')
                    ];
                    
                    // Limpa sessão temporária
                    unset($_SESSION['candidatura_temp']);
                    
                    $_SESSION['flash_success'] = 'Candidatura registrada com sucesso!';
                    header('Location: /code/cipa-t3/candidatura/comprovante');
                    exit;
                } else {
                    $_SESSION['flash_error'] = 'Erro ao registrar candidatura.';
                    header('Location: /code/cipa-t3/candidatura/formulario');
                    exit;
                }
                
            } catch (Exception $e) {
                $_SESSION['flash_error'] = 'Erro: ' . $e->getMessage();
                header('Location: /code/cipa-t3/candidatura/formulario');
                exit;
            }
        }
    }
    
    private function processarUploadFoto($file) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if ($file['size'] > $maxSize) {
            return null;
        }
        
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }
        
        $uploadDir = __DIR__ . '/../uploads/candidatos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('candidato_', true) . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return 'uploads/candidatos/' . $filename;
        }
        
        return null;
    }

    /**
     * Exibe o comprovante de candidatura
     */
    public function comprovanteCandidatura() {
        if (!isset($_SESSION['candidatura_sucesso'])) {
            header('Location: /code/cipa-t3/candidatura');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $dados = $_SESSION['candidatura_sucesso'];
            require_once __DIR__ . "/../view/candidatura/comprovante.php";
            return;
        }
    }
}
