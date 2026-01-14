<?php

require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/ListaCandidatos.php";

class ListaCandidatosRepository {
    
    public function adicionarCandidatoAEleicao($idCandidato, $idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "INSERT INTO lista_candidatos (candidato_fk, eleicao_fk, data_registro_lista_candidato, quantidade_votos_lista_candidato) 
                    VALUES (?, ?, ?, 0)";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$idCandidato, $idEleicao, date('Y-m-d H:i:s')]);
        } catch (Exception $e) {
            throw new Exception("Erro ao adicionar candidato à eleição: " . $e->getMessage());
        }
    }
    
    public function removerCandidatoDaEleicao($idCandidato, $idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "DELETE FROM lista_candidatos WHERE candidato_fk = ? AND eleicao_fk = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$idCandidato, $idEleicao]);
        } catch (Exception $e) {
            throw new Exception("Erro ao remover candidato da eleição: " . $e->getMessage());
        }
    }
    
    public function listarCandidatosPorEleicao($idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT lc.*, c.*, u.nome_usuario, u.sobrenome_usuario
                    FROM lista_candidatos lc
                    INNER JOIN candidato c ON lc.candidato_fk = c.id_candidato
                    INNER JOIN usuario u ON c.funcionario_fk = u.id_usuario
                    WHERE lc.eleicao_fk = ? AND c.ativo_candidato = 1
                    ORDER BY c.numero_candidato";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idEleicao]);
            $candidatos = [];
            
            while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $candidatos[] = $dados;
            }
            
            return $candidatos;
        } catch (Exception $e) {
            throw new Exception("Erro ao listar candidatos da eleição: " . $e->getMessage());
        }
    }
    
    public function verificarCandidatoNaEleicao($idCandidato, $idEleicao) {
        try {
            $pdo = Conexao::pegarConexao();
            $sql = "SELECT COUNT(*) as total FROM lista_candidatos WHERE candidato_fk = ? AND eleicao_fk = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idCandidato, $idEleicao]);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            return $total > 0;
        } catch (Exception $e) {
            throw new Exception("Erro ao verificar candidato na eleição: " . $e->getMessage());
        }
    }
}
