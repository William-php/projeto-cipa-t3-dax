<?php

require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/Usuario.php";

class UsuarioRepository {
    
    public function criar(Usuario $usuario) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "INSERT INTO usuario (nome_usuario, sobrenome_usuario, email_usuario, senha_usuario, 
                    data_nascimento_usuario, data_contratacao_usuario, ativo_usuario, adm_usuario, 
                    matricula_usuario, cpf_usuario, telefone_usuario, codigo_voto_usuario, 
                    data_codigo_expiracao, ultimo_acesso_usuario) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $usuario->getNomeUsuario(),
                $usuario->getSobrenomeUsuario(),
                $usuario->getEmailUsuario(),
                password_hash($usuario->getSenhaUsuario(), PASSWORD_DEFAULT),
                $usuario->getDataNascimentoUsuario(),
                $usuario->getDataContratacaoUsuario(),
                $usuario->getAtivoUsuario() ?? 1,
                $usuario->getAdmUsuario() ?? 0,
                $usuario->getMatriculaUsuario(),
                $usuario->getCpfUsuario(),
                $usuario->getTelefoneUsuario(),
                $usuario->getCodigoVotoUsuario(),
                $usuario->getDataCodigoExpiracao(),
                $usuario->getUltimoAcessoUsuario()
            ]);
            
            return $pdo->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Erro ao criar usuário: " . $e->getMessage());
        }
    }
    
    public function buscarPorMatriculaSenha($matricula, $senha) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT * FROM usuario WHERE matricula_usuario = ? AND ativo_usuario = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$matricula]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dados && password_verify($senha, $dados['senha_usuario'])) {
                return $this->hidratarUsuario($dados);
            }
            return null;
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar usuário: " . $e->getMessage());
        }
    }
    
    public function buscarPorCpfMatricula($cpf, $matricula) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT * FROM usuario WHERE cpf_usuario = ? AND matricula_usuario = ? AND ativo_usuario = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cpf, $matricula]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dados) {
                return $this->hidratarUsuario($dados);
            }
            return null;
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar usuário: " . $e->getMessage());
        }
    }
    
    public function listarTodos() {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT * FROM usuario ORDER BY nome_usuario";
            $stmt = $pdo->query($sql);
            $usuarios = [];
            
            while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $usuarios[] = $this->hidratarUsuario($dados);
            }
            
            return $usuarios;
        } catch (Exception $e) {
            throw new Exception("Erro ao listar usuários: " . $e->getMessage());
        }
    }
    
    public function atualizar(Usuario $usuario) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "UPDATE usuario SET nome_usuario = ?, sobrenome_usuario = ?, email_usuario = ?, 
                    data_nascimento_usuario = ?, data_contratacao_usuario = ?, ativo_usuario = ?, 
                    adm_usuario = ?, cpf_usuario = ?, telefone_usuario = ? 
                    WHERE id_usuario = ?";
            
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $usuario->getNomeUsuario(),
                $usuario->getSobrenomeUsuario(),
                $usuario->getEmailUsuario(),
                $usuario->getDataNascimentoUsuario(),
                $usuario->getDataContratacaoUsuario(),
                $usuario->getAtivoUsuario(),
                $usuario->getAdmUsuario(),
                $usuario->getCpfUsuario(),
                $usuario->getTelefoneUsuario(),
                $usuario->getIdUsuario()
            ]);
        } catch (Exception $e) {
            throw new Exception("Erro ao atualizar usuário: " . $e->getMessage());
        }
    }
    
    public function atualizarCodigoVoto($idUsuario, $codigoVoto, $dataExpiracao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "UPDATE usuario SET codigo_voto_usuario = ?, data_codigo_expiracao = ? WHERE id_usuario = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$codigoVoto, $dataExpiracao, $idUsuario]);
        } catch (Exception $e) {
            throw new Exception("Erro ao atualizar código de voto: " . $e->getMessage());
        }
    }
    
    public function excluir($idUsuario) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "DELETE FROM usuario WHERE id_usuario = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$idUsuario]);
        } catch (Exception $e) {
            throw new Exception("Erro ao excluir usuário: " . $e->getMessage());
        }
    }
    
    public function buscarPorId($idUsuario) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT * FROM usuario WHERE id_usuario = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idUsuario]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dados) {
                return $this->hidratarUsuario($dados);
            }
            return null;
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar usuário: " . $e->getMessage());
        }
    }
    
    private function hidratarUsuario($dados) {
        return new Usuario(
            $dados['nome_usuario'],
            $dados['sobrenome_usuario'],
            $dados['email_usuario'],
            $dados['senha_usuario'],
            $dados['data_contratacao_usuario'],
            $dados['data_nascimento_usuario'],
            $dados['ativo_usuario'],
            $dados['adm_usuario'],
            $dados['matricula_usuario'],
            $dados['cpf_usuario'],
            $dados['telefone_usuario'],
            $dados['codigo_voto_usuario'],
            $dados['data_codigo_expiracao'],
            $dados['ultimo_acesso_usuario'],
            $dados['id_usuario']
        );
    }
    
    public function gerarCodigoVotoUnico() {
        do {
            $codigo = substr(strtoupper(md5(uniqid(rand(), true))), 0, 8);
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT COUNT(*) as total FROM usuario WHERE codigo_voto_usuario = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$codigo]);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        } while ($total > 0);
        
        return $codigo;
    }
}
