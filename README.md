# Sistema de Eleições CIPA

Sistema completo para gerenciamento de eleições da Comissão Interna de Prevenção de Acidentes (CIPA).

## 🚀 Tecnologias Utilizadas

- **Backend**: PHP 8+ com arquitetura MVC
- **Banco de Dados**: PostgreSQL
- **Frontend**: Tailwind CSS (responsive design)
- **Template Engine**: PHP nativo com includes

## 📋 Funcionalidades

### 🔐 Módulo de Acesso e Admin
- Login simples com matrícula e senha
- Dashboard administrativo completo
- Gestão de usuários (criar, editar, ativar/desativar)
- Geração de códigos de voto (8 dígitos)
- Gestão de eleições
- Visualização de resultados

### 🗳️ Módulo de Candidatura
- Validação por CPF e matrícula
- Upload de foto 3x4
- Escolha de número de candidato
- Geração de comprovante em PDF/impressão
- Prevenção de números duplicados

### 📊 Módulo de Votação
- Acesso sem senha (apenas CPF + matrícula)
- Cédula eletrônica intuitiva
- Voto em branco permitido
- Bloqueio de voto duplicado
- Comprovante de votação

## 🛠️ Instalação

### Pré-requisitos
- PHP 8.0 ou superior
- PostgreSQL 12 ou superior
- Servidor web (Apache/Nginx)
- Extensões PHP: PDO, PDO_PGSQL, GD

### 1. Configurar Banco de Dados
```bash
# Criar banco de dados
createdb cipa_t3

# Executar script de criação
psql -d cipa_t3 -f database/create_schema.sql
```

### 2. Configurar Conexão
Edite o arquivo `utils/Conexao.php` com suas credenciais PostgreSQL:

```php
$host = "127.0.0.1";
$port = "5432";
$dbname = "cipa_t3";
$user = "postgres";
$password = "sua_senha"; // Altere para sua senha
```

### 3. Configurar Servidor Web
Configure seu servidor para apontar para a pasta do projeto.

#### Apache (.htaccess já incluído)
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php [L]
</IfModule>
```

### 4. Permissões de Pasta
```bash
chmod 755 uploads/
chmod 755 uploads/candidatos/
```

## 🎯 Fluxo de Uso

### Para Administradores
1. Acesse `/code/cipa-t3/login`
2. Use: matrícula `ADMIN001`, senha `admin123`
3. Configure usuários e eleições
4. Gere códigos de voto para os eleitores

### Para Candidatos
1. Acesse `/code/cipa-t3/candidatura`
2. Informe CPF e matrícula
3. Faça upload da foto e escolha número
4. Receba comprovante de candidatura

### Para Eleitores
1. Acesse `/code/cipa-t3/votar`
2. Informe CPF e matrícula
3. Receba código de votação
4. Selecione candidato e vote
5. Receba comprovante de voto

## 📁 Estrutura do Projeto

```
cipa-t3/
├── controller/          # Controllers MVC
├── model/              # Models/Entidades
├── repos/              # Repositories (acesso a dados)
├── view/               # Views/templates
│   ├── admin/         # Views administrativas
│   ├── candidatura/   # Views de candidatura
│   └── votacao/       # Views de votação
├── utils/              # Classes utilitárias
├── uploads/            # Arquivos upload
├── database/           # Scripts SQL
└── routes.php          # Roteamento
```

## 🔧 Configurações Adicionais

### Upload de Fotos
- Formatos permitidos: JPEG, PNG, GIF
- Tamanho máximo: 5MB
- Local: `uploads/candidatos/`

### Códigos de Voto
- 8 dígitos alfanuméricos
- Expiração: 24 horas (configurável)
- Únicos por usuário

### Segurança
- Senhas hash com `password_hash()`
- SQL Injection prevention com prepared statements
- Validação de CPF
- Sessões seguras

## 🐛 Troubleshooting

### Erro de Conexão
Verifique se o PostgreSQL está rodando e se as credenciais em `utils/Conexao.php` estão corretas.

### Upload Falhando
Verifique permissões da pasta `uploads/candidatos/` e se a extensão GD está instalada.

### Rotas Não Funcionando
Verifique se o mod_rewrite está ativado no Apache e se o .htaccess está sendo processado.

## 📝 Licença

Este projeto foi desenvolvido para uso interno da empresa.

## 🤝 Suporte

Para dúvidas ou problemas, entre em contato com o administrador do sistema.
