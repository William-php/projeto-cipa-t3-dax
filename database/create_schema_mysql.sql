-- Schema do Banco de Dados CIPA - MySQL
-- Execute este script para criar as tabelas do sistema

-- Criação da tabela usuario
CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome_usuario VARCHAR(100) NOT NULL,
    sobrenome_usuario VARCHAR(100) NOT NULL,
    email_usuario VARCHAR(150) UNIQUE,
    senha_usuario VARCHAR(255) NOT NULL,
    data_nascimento_usuario DATE,
    data_contratacao_usuario DATE,
    ativo_usuario BOOLEAN DEFAULT TRUE,
    adm_usuario BOOLEAN DEFAULT FALSE,
    matricula_usuario VARCHAR(50) UNIQUE NOT NULL,
    cpf_usuario VARCHAR(14) UNIQUE NOT NULL,
    telefone_usuario VARCHAR(20),
    codigo_voto_usuario VARCHAR(8) UNIQUE,
    data_codigo_expiracao DATETIME,
    ultimo_acesso_usuario TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criação da tabela candidato
CREATE TABLE IF NOT EXISTS candidato (
    id_candidato INT AUTO_INCREMENT PRIMARY KEY,
    funcionario_fk INT NOT NULL,
    foto_candidato VARCHAR(255),
    numero_candidato INT NOT NULL,
    data_registro_candidato TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ativo_candidato BOOLEAN DEFAULT TRUE,
    status_candidato VARCHAR(50) DEFAULT 'Candidato',
    FOREIGN KEY (funcionario_fk) REFERENCES usuario(id_usuario) ON DELETE CASCADE
);

-- Criação da tabela eleicao
CREATE TABLE IF NOT EXISTS eleicao (
    id_eleicao INT AUTO_INCREMENT PRIMARY KEY,
    titulo_eleicao VARCHAR(200) NOT NULL,
    descricao_eleicao TEXT,
    data_registro_eleicao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_inicio_eleicao DATETIME NOT NULL,
    data_fim_eleicao DATETIME NOT NULL,
    ativo_eleicao BOOLEAN DEFAULT FALSE,
    status_eleicao VARCHAR(50) DEFAULT 'Pendente',
    permite_voto_branco BOOLEAN DEFAULT TRUE
);

-- Tabela de junção entre candidato e eleicao
CREATE TABLE IF NOT EXISTS lista_candidatos (
    id_lista_candidato INT AUTO_INCREMENT PRIMARY KEY,
    candidato_fk INT NOT NULL,
    eleicao_fk INT NOT NULL,
    data_registro_lista_candidato TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    quantidade_votos_lista_candidato INT DEFAULT 0,
    UNIQUE KEY unique_candidato_eleicao (candidato_fk, eleicao_fk),
    FOREIGN KEY (candidato_fk) REFERENCES candidato(id_candidato) ON DELETE CASCADE,
    FOREIGN KEY (eleicao_fk) REFERENCES eleicao(id_eleicao) ON DELETE CASCADE
);

-- Criação da tabela voto
CREATE TABLE IF NOT EXISTS voto (
    id_voto INT AUTO_INCREMENT PRIMARY KEY,
    funcionario_fk INT NOT NULL,
    eleicao_fk INT NOT NULL,
    data_hora_voto TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_funcionario_eleicao (funcionario_fk, eleicao_fk),
    FOREIGN KEY (funcionario_fk) REFERENCES usuario(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (eleicao_fk) REFERENCES eleicao(id_eleicao) ON DELETE CASCADE
);

-- Criação da tabela branco_nulo
CREATE TABLE IF NOT EXISTS branco_nulo (
    id_branco_nulo INT AUTO_INCREMENT PRIMARY KEY,
    eleicao_fk INT NOT NULL,
    quantidade_branco INT DEFAULT 0,
    quantidade_nulo INT DEFAULT 0,
    UNIQUE KEY unique_eleicao (eleicao_fk),
    FOREIGN KEY (eleicao_fk) REFERENCES eleicao(id_eleicao) ON DELETE CASCADE
);

-- Criação da tabela documentos
CREATE TABLE IF NOT EXISTS documentos (
    id_documento INT AUTO_INCREMENT PRIMARY KEY,
    eleicao_fk INT,
    titulo_documento VARCHAR(200) NOT NULL,
    tipo_documento VARCHAR(50),
    arquivo_documento VARCHAR(255),
    data_registro_documento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_inicio_documento DATETIME,
    data_fim_documento DATETIME,
    FOREIGN KEY (eleicao_fk) REFERENCES eleicao(id_eleicao) ON DELETE SET NULL
);

-- Índices para melhor performance
CREATE INDEX idx_usuario_matricula ON usuario(matricula_usuario);
CREATE INDEX idx_usuario_cpf ON usuario(cpf_usuario);
CREATE INDEX idx_usuario_codigo_voto ON usuario(codigo_voto_usuario);
CREATE INDEX idx_candidato_funcionario ON candidato(funcionario_fk);
CREATE INDEX idx_candidato_numero ON candidato(numero_candidato);
CREATE INDEX idx_lista_candidatos_eleicao ON lista_candidatos(eleicao_fk);
CREATE INDEX idx_voto_funcionario ON voto(funcionario_fk);
CREATE INDEX idx_voto_eleicao ON voto(eleicao_fk);
CREATE INDEX idx_eleicao_ativa ON eleicao(ativo_eleicao);
CREATE INDEX idx_eleicao_periodo ON eleicao(data_inicio_eleicao, data_fim_eleicao);

-- Inserir usuário administrador padrão (senha: admin123)
INSERT INTO usuario (nome_usuario, sobrenome_usuario, email_usuario, senha_usuario, matricula_usuario, cpf_usuario, adm_usuario, ativo_usuario)
VALUES ('Admin', 'Sistema', 'admin@cipa.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN001', '000.000.000-00', TRUE, TRUE)
ON DUPLICATE KEY UPDATE matricula_usuario = matricula_usuario;

-- Inserir eleição de exemplo
INSERT INTO eleicao (titulo_eleicao, descricao_eleicao, data_inicio_eleicao, data_fim_eleicao, ativo_eleicao, status_eleicao)
VALUES ('Eleição CIPA 2024/2025', 'Eleição para membros da Comissão Interna de Prevenção de Acidentes', 
        NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), FALSE, 'Pendente')
ON DUPLICATE KEY UPDATE titulo_eleicao = titulo_eleicao;
