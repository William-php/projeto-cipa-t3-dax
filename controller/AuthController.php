<?php
require_once __DIR__ . "/../repos/UsuarioDAO.php";
require_once __DIR__ . "/../model/Usuario.php";

class AuthController {

    private $usuarioDAO;

    public function __construct() {
        // Inicializa a sessão se ainda não estiver iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->usuarioDAO = new UsuarioDAO();
    }

    // --- MÉTODOS DE AUTENTICAÇÃO ---

    /**
     * Processa o login do usuário
     */
    public function login() {
        // Se for GET, apenas mostra a view
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once __DIR__ . "/../view/login.php";
            return;
        }

        // Se for POST, processa os dados
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $matricula = $_POST['matricula'] ?? '';
            $senha = $_POST['senha'] ?? '';
    
            if (empty($matricula) || empty($senha)) {
                $_SESSION['flash'] = 'Preencha matrícula e senha.';
                header('Location: /code/cipa-t3/login');
                exit;
            }            
            $usuario = $this->usuarioDAO->buscarPorMatriculaESenha($matricula, $senha);                    
            if ($usuario) {
                // Define dados da sessão
                $_SESSION['usuario_id'] = $usuario->getIdUsuario();
                $_SESSION['usuario_nome'] = $usuario->getNomeUsuario();
                $_SESSION['usuario_adm'] = $usuario->getAdmUsuario();
                
                // Redirecionamento baseado no nível de acesso
                if ($this->ehAdmin()) {
                    header('Location: /code/cipa-t3/admin');
                    exit;
                } else {
                    header('Location: /code/cipa-t3/'); // Home do usuário comum
                    exit;
                }
            }
    
            $_SESSION['flash'] = 'Credenciais inválidas.';
            header('Location: /code/cipa-t3/login');
            exit;
        }

    }

    public function logout() {
        session_destroy();
        header('Location: /code/cipa-t3/login');
        exit;
    }

    // --- MÉTODOS DE ADMINISTRAÇÃO ---

    public function adminDashboard() {
        $this->requerAdmin(); // Proteção de rota

        // Busca dados necessários para a view
        $usuarios = $this->usuarioDAO->listarTodos();
        
        // Inclui a view passando as variáveis
        require_once __DIR__ . "/../view/admin/dashboard.php";
    }

    /**
     * Gera o Hash de 8 dígitos para votação
     */
    public function gerarCodigoVoto() {
        $this->requerAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /code/cipa-t3/admin');
            exit;
        }

        $idUsuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);

        if (!$idUsuario) {
            $_SESSION['flash_error'] = 'Usuário inválido.';
            header('Location: /code/cipa-t3/admin');
            exit;
        }

        // Gera hash seguro de 8 caracteres (4 bytes convertidos para hex)
        $codigo = $this->usuarioDAO->gerarCodigoVotoUnico();
        
        // Define expiração (ex: 24h)
        $dataExp = date('Y-m-d H:i:s', strtotime('+1 day'));

        // Chama o repositório para salvar
        if ($this->usuarioDAO->atualizarCodigoVoto($idUsuario, $codigo, $dataExp)) {
            $_SESSION['flash_success'] = "Código gerado com sucesso: <strong>$codigo</strong>";
        } else {
            $_SESSION['flash_error'] = "Erro ao gerar código no banco de dados.";
        }

        header('Location: /code/cipa-t3/admin');
        exit;
    }

    // --- MÉTODOS AUXILIARES (HELPER METHODS) ---

    public function estaLogado() {
        return isset($_SESSION['usuario_id']);
    }

    public function ehAdmin() {
        return $this->estaLogado() && (bool)$_SESSION['usuario_adm'] === true;
    }

    /**
     * Bloqueia acesso se não estiver logado
     */
    public function requerLogin() {
        if (!$this->estaLogado()) {
            header('Location: /code/cipa-t3/login');
            exit;
        }
    }

    /**
     * Bloqueia acesso se não for Admin
     */
    public function requerAdmin() {
        $this->requerLogin();
        if (!$this->ehAdmin()) {
            // Pode redirecionar para uma página de erro ou home
            echo "Acesso Negado: Apenas administradores.";
            exit;
        }
    }
}
?>