<?php

require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/Voto.php";

class VotoRepository {
    
    public function registrarVoto($idFuncionario, $idEleicao, $idCandidato = null) {
        try {
            $pdo = Conexao::pegarConexao();
            $pdo->beginTransaction();
            
            // Verifica se o usuário já votou nesta eleição
            $sqlVerifica = "SELECT COUNT(*) as total FROM voto WHERE funcionario_fk = ? AND eleicao_fk = ?";
            $stmtVerifica = $pdo->prepare($sqlVerifica);
            $stmtVerifica->execute([$idFuncionario, $idEleicao]);
            $total = $stmtVerifica->fetch(PDO::FETCH_ASSOC)['total'];
            
            if ($total > 0) {
                $pdo->rollBack();
                throw new Exception("Você já votou nesta eleição.");
            }
            
            // Registra o voto
            $sql = "INSERT INTO voto (funcionario_fk, eleicao_fk, data_hora_voto) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idFuncionario, $idEleicao, date('Y-m-d H:i:s')]);
            
            // Se for voto em candidato, atualiza a contagem
            if ($idCandidato) {
                $sqlAtualiza = "UPDATE lista_candidatos SET quantidade_votos_lista_candidato = quantidade_votos_lista_candidato + 1 
                               WHERE candidato_fk = ? AND eleicao_fk = ?";
                $stmtAtualiza = $pdo->prepare($sqlAtualiza);
                $stmtAtualiza->execute([$idCandidato, $idEleicao]);
            } else {
                // Voto em branco/nulo - PostgreSQL UPSERT syntax
                $sqlBranco = "INSERT INTO branco_nulo (eleicao_fk, quantidade_branco, quantidade_nulo) 
                              VALUES (?, 1, 0) 
                              ON CONFLICT (eleicao_fk) DO UPDATE SET 
                              quantidade_branco = branco_nulo.quantidade_branco + 1";
                $stmtBranco = $pdo->prepare($sqlBranco);
                $stmtBranco->execute([$idEleicao]);
            }
            
            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new Exception("Erro ao registrar voto: " . $e->getMessage());
        }
    }
    
    public function verificarSeVotou($idFuncionario, $idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT COUNT(*) as total FROM voto WHERE funcionario_fk = ? AND eleicao_fk = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idFuncionario, $idEleicao]);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            return $total > 0;
        } catch (Exception $e) {
            throw new Exception("Erro ao verificar voto: " . $e->getMessage());
        }
    }
    
    public function listarVotantesPorEleicao($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT v.*, u.nome_usuario, u.sobrenome_usuario, u.matricula_usuario, u.cpf_usuario
                    FROM voto v 
                    INNER JOIN usuario u ON v.funcionario_fk = u.id_usuario 
                    WHERE v.eleicao_fk = ? 
                    ORDER BY v.data_hora_voto DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idEleicao]);
            $votantes = [];
            
            while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $votantes[] = $dados;
            }
            
            return $votantes;
        } catch (Exception $e) {
            throw new Exception("Erro ao listar votantes: " . $e->getMessage());
        }
    }
    
    public function contarVotosPorEleicao($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT COUNT(*) as total FROM voto WHERE eleicao_fk = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idEleicao]);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            return $total;
        } catch (Exception $e) {
            throw new Exception("Erro ao contar votos: " . $e->getMessage());
        }
    }
    
    public function getResultados($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            
            // Resultados dos candidatos
            $sqlCandidatos = "SELECT c.id_candidato, c.numero_candidato, u.nome_usuario, u.sobrenome_usuario,
                             lc.quantidade_votos_lista_candidato as votos
                             FROM lista_candidatos lc
                             INNER JOIN candidato c ON lc.candidato_fk = c.id_candidato
                             INNER JOIN usuario u ON c.funcionario_fk = u.id_usuario
                             WHERE lc.eleicao_fk = ?
                             ORDER BY lc.quantidade_votos_lista_candidato DESC";
            $stmtCandidatos = $pdo->prepare($sqlCandidatos);
            $stmtCandidatos->execute([$idEleicao]);
            $candidatos = $stmtCandidatos->fetchAll(PDO::FETCH_ASSOC);
            
            // Votos em branco/nulo
            $sqlBrancoNulo = "SELECT quantidade_branco, quantidade_nulo FROM branco_nulo WHERE eleicao_fk = ?";
            $stmtBrancoNulo = $pdo->prepare($sqlBrancoNulo);
            $stmtBrancoNulo->execute([$idEleicao]);
            $brancoNulo = $stmtBrancoNulo->fetch(PDO::FETCH_ASSOC);
            
            return [
                'candidatos' => $candidatos,
                'brancos' => $brancoNulo['quantidade_branco'] ?? 0,
                'nulos' => $brancoNulo['quantidade_nulo'] ?? 0,
                'total' => array_sum(array_column($candidatos, 'votos')) + ($brancoNulo['quantidade_branco'] ?? 0) + ($brancoNulo['quantidade_nulo'] ?? 0)
            ];
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar resultados: " . $e->getMessage());
        }
    }
}
