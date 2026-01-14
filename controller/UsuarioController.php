<?php
require_once __DIR__ .  "/../repos/UsuarioDAO.php";
require_once __DIR__ . "/../model/Usuario.php";
class UsuarioController {
    private $usuarioDAO;
    public function __construct() {
        $this->usuarioDAO = new UsuarioDAO();
    }
    public function inserirUsuario($requisicao) {
        if ($requisicao === "POST") {
            try {
                // Validação básica
                $nome = $_POST["nome_usuario"] ?? '';
                $sobrenome = $_POST["sobrenome_usuario"] ?? '';
                $email = $_POST["email_usuario"] ?? null;
                $senha = $_POST["senha_usuario"] ?? '';
                $senhaConfirmar = $_POST["confirmar_senha"] ?? '';
                $dataContratacao = $_POST["data_contratacao_usuario"] ?? null;
                $dataNascimento = $_POST["data_nascimento_usuario"] ?? null;
                $ativo = isset($_POST["ativo_usuario"]) ? 1 : 0;
                $adm = isset($_POST["adm_usuario"]) ? 1 : 0;
                $matricula = $_POST["matricula_usuario"] ?? '';
                $cpf = $_POST["cpf_usuario"] ?? '';
                $telefone = $_POST["telefone_usuario"] ?? null;

                // Validações
                if (empty($nome) || empty($sobrenome) || empty($senha) || empty($matricula) || empty($cpf)) {
                    $_SESSION['flash_error'] = 'Preencha todos os campos obrigatórios.';
                    header('Location: /code/cipa-t3/usuario/cadastro');
                    exit;
                }

                if ($senha !== $senhaConfirmar) {
                    $_SESSION['flash_error'] = 'As senhas não coincidem.';
                    header('Location: /code/cipa-t3/usuario/cadastro');
                    exit;
                }

                // Hash da senha
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                $model = new Usuario(
                    $nome,
                    $sobrenome,
                    $email,
                    $senhaHash,
                    $dataContratacao,
                    $dataNascimento,
                    $ativo,
                    $adm,
                    $matricula,
                    $cpf,
                    $telefone,
                    null, // código_voto_usuario
                    null, // data_codigo_expiracao
                    null  // ultimo_acesso_usuario
                );

                $resposta = $this->usuarioDAO->inserir($model);
                
                if ($resposta) {
                    $_SESSION['flash_success'] = 'Usuário criado com sucesso!';
                    header('Location: /code/cipa-t3/admin');
                    exit;
                } else {
                    $_SESSION['flash_error'] = 'Erro ao criar usuário.';
                    header('Location: /code/cipa-t3/usuario/cadastro');
                    exit;
                }
                
            } catch (Exception $e) {
                $_SESSION['flash_error'] = 'Erro: ' . $e->getMessage();
                header('Location: /code/cipa-t3/usuario/cadastro');
                exit;
            }
        }
    }

    public function listarTodosUsuario($requisicao) {
        if ($requisicao === "GET") {
            $resposta = $this->usuarioDAO->listarTodos();            
            if ($resposta) {
                $_SESSION["lista_usuario"] = $resposta;
                include "./view/usuario/lista.php";
            }
        }
    }

    public function atualizarUsuario($requisicao) {
        if ($requisicao === "GET") {
            include "./view/usuario/edita.php";
        }
    }
}
