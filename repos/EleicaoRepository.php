<?php

require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/Eleicao.php";

class EleicaoRepository {
    
    public function criar(Eleicao $eleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "INSERT INTO eleicao (titulo_eleicao, descricao_eleicao, data_registro_eleicao, 
                    data_inicio_eleicao, data_fim_eleicao, ativo_eleicao, status_eleicao, permite_voto_branco) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $eleicao->getTituloEleicao(),
                $eleicao->getDescricaoEleicao(),
                $eleicao->getDataRegistroEleicao() ?? date('Y-m-d H:i:s'),
                $eleicao->getDataInicioEleicao(),
                $eleicao->getDataFimEleicao(),
                $eleicao->getAtivoEleicao() ?? 0,
                $eleicao->getStatusEleicao() ?? 'Pendente',
                $eleicao->getPermiteVotoBranco() ?? 1
            ]);
            
            return $pdo->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Erro ao criar eleição: " . $e->getMessage());
        }
    }
    
    public function buscarPorId($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT * FROM eleicao WHERE id_eleicao = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idEleicao]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dados) {
                return $this->hidratarEleicao($dados);
            }
            return null;
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar eleição: " . $e->getMessage());
        }
    }
    
    public function buscarAtiva() {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT * FROM eleicao 
                    WHERE ativo_eleicao = 1 
                    AND data_inicio_eleicao <= NOW() 
                    AND data_fim_eleicao >= NOW()
                    ORDER BY data_inicio_eleicao DESC 
                    LIMIT 1";
            $stmt = $pdo->query($sql);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dados) {
                return $this->hidratarEleicao($dados);
            }
            return null;
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar eleição ativa: " . $e->getMessage());
        }
    }
    
    public function listarTodas() {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT * FROM eleicao ORDER BY data_registro_eleicao DESC";
            $stmt = $pdo->query($sql);
            $eleicoes = [];
            
            while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $eleicoes[] = $this->hidratarEleicao($dados);
            }
            
            return $eleicoes;
        } catch (Exception $e) {
            throw new Exception("Erro ao listar eleições: " . $e->getMessage());
        }
    }
    
    public function atualizar(Eleicao $eleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "UPDATE eleicao SET titulo_eleicao = ?, descricao_eleicao = ?, 
                    data_inicio_eleicao = ?, data_fim_eleicao = ?, ativo_eleicao = ?, 
                    status_eleicao = ?, permite_voto_branco = ? 
                    WHERE id_eleicao = ?";
            
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $eleicao->getTituloEleicao(),
                $eleicao->getDescricaoEleicao(),
                $eleicao->getDataInicioEleicao(),
                $eleicao->getDataFimEleicao(),
                $eleicao->getAtivoEleicao(),
                $eleicao->getStatusEleicao(),
                $eleicao->getPermiteVotoBranco(),
                $eleicao->getIdEleicao()
            ]);
        } catch (Exception $e) {
            throw new Exception("Erro ao atualizar eleição: " . $e->getMessage());
        }
    }
    
    public function ativar($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            
            // Desativa todas as outras eleições
            $sql1 = "UPDATE eleicao SET ativo_eleicao = 0 WHERE id_eleicao != ?";
            $stmt1 = $pdo->prepare($sql1);
            $stmt1->execute([$idEleicao]);
            
            // Ativa a eleição selecionada
            $sql2 = "UPDATE eleicao SET ativo_eleicao = 1 WHERE id_eleicao = ?";
            $stmt2 = $pdo->prepare($sql2);
            return $stmt2->execute([$idEleicao]);
        } catch (Exception $e) {
            throw new Exception("Erro ao ativar eleição: " . $e->getMessage());
        }
    }
    
    public function desativar($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "UPDATE eleicao SET ativo_eleicao = 0 WHERE id_eleicao = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$idEleicao]);
        } catch (Exception $e) {
            throw new Exception("Erro ao desativar eleição: " . $e->getMessage());
        }
    }
    
    public function excluir($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "DELETE FROM eleicao WHERE id_eleicao = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$idEleicao]);
        } catch (Exception $e) {
            throw new Exception("Erro ao excluir eleição: " . $e->getMessage());
        }
    }
    
    private function hidratarEleicao($dados) {
        return new Eleicao(
            $dados['titulo_eleicao'],
            $dados['descricao_eleicao'],
            $dados['data_registro_eleicao'],
            $dados['data_inicio_eleicao'],
            $dados['data_fim_eleicao'],
            $dados['ativo_eleicao'],
            $dados['status_eleicao'],
            $dados['permite_voto_branco'],
            $dados['id_eleicao']
        );
    }
}
