<?php

require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/Candidato.php";

class CandidatoRepository {
    
    public function criar(Candidato $candidato) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "INSERT INTO candidato (funcionario_fk, foto_candidato, numero_candidato, 
                    data_registro_candidato, ativo_candidato, status_candidato) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $candidato->getFuncionario_fk(),
                $candidato->getFoto_candidato(),
                $candidato->getNumero_candidato(),
                $candidato->getData_registro_candidato() ?? date('Y-m-d H:i:s'),
                $candidato->getAtivo_candidato() ?? 1,
                $candidato->getStatus_candidato() ?? 'Candidato'
            ]);
            
            return $pdo->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Erro ao criar candidato: " . $e->getMessage());
        }
    }
    
    public function buscarPorId($idCandidato) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT c.*, u.nome_usuario, u.sobrenome_usuario 
                    FROM candidato c 
                    INNER JOIN usuario u ON c.funcionario_fk = u.id_usuario 
                    WHERE c.id_candidato = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idCandidato]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dados) {
                return $this->hidratarCandidato($dados);
            }
            return null;
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar candidato: " . $e->getMessage());
        }
    }
    
    public function buscarPorFuncionario($idFuncionario) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT * FROM candidato WHERE funcionario_fk = ? AND ativo_candidato = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idFuncionario]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dados) {
                return $this->hidratarCandidato($dados);
            }
            return null;
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar candidato: " . $e->getMessage());
        }
    }
    
    public function listarPorEleicao($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT c.*, u.nome_usuario, u.sobrenome_usuario, lc.quantidade_votos_lista_candidato
                    FROM candidato c 
                    INNER JOIN usuario u ON c.funcionario_fk = u.id_usuario 
                    INNER JOIN lista_candidatos lc ON c.id_candidato = lc.candidato_fk
                    WHERE lc.eleicao_fk = ? AND c.ativo_candidato = 1
                    ORDER BY c.numero_candidato";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idEleicao]);
            $candidatos = [];
            
            while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $candidatos[] = $this->hidratarCandidato($dados);
            }
            
            return $candidatos;
        } catch (Exception $e) {
            throw new Exception("Erro ao listar candidatos: " . $e->getMessage());
        }
    }
    
    public function verificarNumeroExistente($numeroCandidato, $idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT COUNT(*) as total 
                    FROM candidato c 
                    INNER JOIN lista_candidatos lc ON c.id_candidato = lc.candidato_fk
                    WHERE c.numero_candidato = ? AND lc.eleicao_fk = ? AND c.ativo_candidato = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$numeroCandidato, $idEleicao]);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            return $total > 0;
        } catch (Exception $e) {
            throw new Exception("Erro ao verificar número do candidato: " . $e->getMessage());
        }
    }
    
    public function atualizar(Candidato $candidato) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "UPDATE candidato SET foto_candidato = ?, numero_candidato = ?, 
                    ativo_candidato = ?, status_candidato = ? 
                    WHERE id_candidato = ?";
            
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $candidato->getFoto_candidato(),
                $candidato->getNumero_candidato(),
                $candidato->getAtivo_candidato(),
                $candidato->getStatus_candidato(),
                $candidato->getId_candidato()
            ]);
        } catch (Exception $e) {
            throw new Exception("Erro ao atualizar candidato: " . $e->getMessage());
        }
    }
    
    public function excluir($idCandidato) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "DELETE FROM candidato WHERE id_candidato = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$idCandidato]);
        } catch (Exception $e) {
            throw new Exception("Erro ao excluir candidato: " . $e->getMessage());
        }
    }
    
    private function hidratarCandidato($dados) {
        $candidato = new Candidato(
            $dados['funcionario_fk'],
            $dados['foto_candidato'],
            $dados['numero_candidato'],
            $dados['data_registro_candidato'],
            $dados['ativo_candidato'],
            $dados['status_candidato'],
            $dados['id_candidato']
        );
        
        // Adiciona informações extras se disponíveis
        if (isset($dados['nome_usuario'])) {
            $candidato->nome_usuario = $dados['nome_usuario'];
        }
        if (isset($dados['sobrenome_usuario'])) {
            $candidato->sobrenome_usuario = $dados['sobrenome_usuario'];
        }
        if (isset($dados['quantidade_votos_lista_candidato'])) {
            $candidato->quantidade_votos = $dados['quantidade_votos_lista_candidato'];
        }
        
        return $candidato;
    }
}
