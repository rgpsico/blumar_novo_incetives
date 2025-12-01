# 🔐 Sistema de Autenticação Separado

## 📋 Visão Geral

A autenticação foi separada do arquivo `lista_conteudo.php` para melhor organização e manutenibilidade do código.

---

## 📁 Estrutura dos Arquivos

### Antes (Tudo em um arquivo)
```
lista_conteudo.php
├── Autenticação (linhas 6-241)
├── Exibição de conteúdo (linhas 242-1010)
└── Scripts e HTML
```

### Depois (Separado)
```
autenticar.php          ← APENAS autenticação
└── lista_conteudo.php  ← APENAS exibição de conteúdo
```

---

## 🔄 Fluxo de Autenticação

### 1️⃣ **index.php** (Página de Login)
```
┌─────────────┐
│  index.php  │
│  (formulário│
│   de login) │
└──────┬──────┘
       │ POST: login + senha
       ↓
```

### 2️⃣ **autenticar.php** (Processa Login)
```
┌──────────────────┐
│  autenticar.php  │
├──────────────────┤
│ 1. Valida dados  │
│ 2. Consulta BD   │
│ 3. Cria sessão   │
│ 4. Registra log  │
│ 5. Redireciona   │
└────────┬─────────┘
         │
         ↓
```

### 3️⃣ **lista_conteudo.php** (Exibe Sistema)
```
┌─────────────────────┐
│ lista_conteudo.php  │
├─────────────────────┤
│ - Verifica sessão   │
│ - Exibe menu        │
│ - Carrega conteúdo  │
└─────────────────────┘
```

---

## 🎯 Vantagens da Separação

### ✅ Organização
- Código mais limpo e legível
- Responsabilidade única (Single Responsibility Principle)
- Facilita manutenção

### ✅ Segurança
- Lógica de autenticação isolada
- Mais fácil de auditar
- Reduz risco de expor código sensível

### ✅ Reutilização
- `autenticar.php` pode ser usado em outros lugares
- Facilita criar diferentes pontos de entrada

### ✅ Debugging
- Mais fácil encontrar problemas
- Logs mais específicos
- Testes mais simples

---

## 📝 Arquivo autenticar.php

### O que faz:

#### 1. **Inicia Sessão**
```php
if (!isset($_SESSION)) {
    session_start();
}
```

#### 2. **Valida Requisição**
```php
// Verifica se recebeu POST de login
if (!isset($_POST["login"])) {
    header('Location: index.php');
    exit();
}
```

#### 3. **Autentica Usuário**
Verifica em duas tabelas:
- `sbd95.func` (sistema Blumar)
- `conteudo_internet.acesso_conteudo` (cadastro específico)

#### 4. **Cria Variáveis de Sessão**
```php
$_SESSION['user'] = $pk_acesso;
$_SESSION['nome_user'] = $nome;
$_SESSION['email_usuario'] = $email;
// ... e mais 30+ variáveis
```

#### 5. **Registra Log**
```php
$query_log = "INSERT INTO conteudo_internet.log_adm_conteudo
              (usuario, acao, data, fk_conteudo)
              VALUES (...)";
```

#### 6. **Redireciona**
```php
// Se autenticado com sucesso
header('Location: lista_conteudo.php');

// Se falhou
header('Location: index.php');
```

---

## 🔒 Variáveis de Sessão Criadas

O arquivo `autenticar.php` cria **35+ variáveis de sessão**:

### Dados do Usuário
- `$_SESSION['user']` - ID do acesso
- `$_SESSION['nome_user']` - Nome para exibição
- `$_SESSION['email_usuario']` - Email
- `$_SESSION['pk_usuario']` - Chave primária
- `$_SESSION['nivel']` - Nível de acesso
- `$_SESSION['cod_sis']` - Código do sistema

### Permissões (true/false)
- `$_SESSION['cad_cidade']`
- `$_SESSION['cad_hotel']`
- `$_SESSION['cad_tours']`
- `$_SESSION['cad_eco']`
- `$_SESSION['cad_restaurante']`
- `$_SESSION['cad_venues']`
- `$_SESSION['cad_various']`
- `$_SESSION['cad_quotes']`
- `$_SESSION['cad_abt']`
- `$_SESSION['cad_news']`
- `$_SESSION['cad_guias']`
- `$_SESSION['log_conteudo']`
- ... e mais 20 permissões

---

## 🛠️ Como Usar

### Configurar o Formulário de Login

**index.php:**
```html
<form action="autenticar.php" method="post">
    <input type="text" name="login" placeholder="Username" required>
    <input type="password" name="pass" placeholder="Password" required>
    <button type="submit">Login</button>
</form>
```

### Exibir Mensagens de Erro

**index.php:**
```php
<?php
session_start();
if (isset($_SESSION['erro_login'])) {
    echo '<div class="alert">' . $_SESSION['erro_login'] . '</div>';
    unset($_SESSION['erro_login']);
}
?>
```

---

## 🔐 Lógica de Autenticação

### Etapa 1: Verifica Sistema Blumar
```sql
SELECT * FROM sbd95.func
WHERE upper(nome) = '$login'
AND senha_md5 = '$passmd5'
AND desativado = 'false'
```

### Etapa 2: Se não encontrou, verifica Cadastro de Conteúdo
```sql
SELECT * FROM conteudo_internet.acesso_conteudo
WHERE login='$login'
AND pass='$pass'
AND conteudo_site='true'
```

### Etapa 3: Busca Permissões
```sql
SELECT * FROM conteudo_internet.acesso_conteudo
WHERE fk_usuario = $pk_usuario
AND conteudo_site = 'true'
```

### Etapa 4: Cria Sessão e Redireciona
```php
$_SESSION['user'] = $pk_acesso;
header('Location: lista_conteudo.php');
```

---

## 🧪 Testando a Autenticação

### Teste 1: Login Correto
```
1. Acesse: index.php
2. Digite credenciais válidas
3. Clique em Login
4. Deve redirecionar para lista_conteudo.php
5. Deve exibir menu com permissões
```

### Teste 2: Login Incorreto
```
1. Acesse: index.php
2. Digite credenciais inválidas
3. Clique em Login
4. Deve voltar para index.php
5. Deve exibir mensagem de erro
```

### Teste 3: Acesso Direto
```
1. Tente acessar: lista_conteudo.php (sem login)
2. Deve redirecionar para index.php
```

---

## 🚨 Mensagens de Erro

O arquivo `autenticar.php` define mensagens de erro na sessão:

```php
// Credenciais inválidas
$_SESSION['erro_login'] = 'Login ou senha incorretos.';

// Usuário sem permissões
$_SESSION['erro_login'] = 'Usuário sem permissões de acesso.';
```

---

## 📊 Tabelas do Banco de Dados

### `sbd95.func`
Funcionários do sistema Blumar
- `cod_sis` - Código do sistema
- `nome` - Nome do funcionário
- `senha_md5` - Senha criptografada
- `nivel` - Nível de acesso
- `desativado` - Flag ativo/inativo

### `conteudo_internet.usuario`
Usuários do sistema de conteúdo
- `pk_usuario` - Chave primária
- `email` - Email
- `apelido` - Apelido
- `nome` - Nome completo
- `cod_sis` - Ligação com sbd95.func
- `ativo` - Flag ativo/inativo

### `conteudo_internet.acesso_conteudo`
Permissões de acesso
- `pk_acesso` - Chave primária
- `fk_usuario` - Referência ao usuário
- `login` - Login do acesso
- `pass` - Senha do acesso
- `conteudo_site` - Acesso ao site de conteúdo
- `cad_cidade`, `cad_hotel`, etc - Permissões específicas

---

## 🔄 Alterações Necessárias

### 1. Atualizar Formulário de Login

**Antes:**
```html
<form action="lista_conteudo.php" method="post">
```

**Depois:**
```html
<form action="autenticar.php" method="post">
```

### 2. Modificar lista_conteudo.php

Remover toda a lógica de autenticação (linhas 6-241) e manter apenas:
```php
<?php
session_start();

// Verifica se está autenticado
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

// Resto do código de exibição...
?>
```

---

## 📋 Checklist de Implementação

- [x] Criar arquivo `autenticar.php`
- [ ] Atualizar formulário de login no `index.php`
- [ ] Simplificar `lista_conteudo.php`
- [ ] Adicionar exibição de mensagens de erro
- [ ] Testar login com credenciais válidas
- [ ] Testar login com credenciais inválidas
- [ ] Testar acesso direto sem autenticação
- [ ] Verificar logs no banco de dados

---

## 💡 Próximos Passos Sugeridos

1. **Criar página de logout**
   - `logout.php` - Destroi sessão e redireciona

2. **Adicionar validação de sessão**
   - Verificar timeout de sessão
   - Renovar sessão automaticamente

3. **Melhorar segurança**
   - Usar password_hash() em vez de MD5
   - Implementar proteção contra brute force
   - Adicionar CSRF tokens

4. **Logs mais detalhados**
   - Registrar tentativas falhas
   - Registrar IP do usuário
   - Alertar sobre acessos suspeitos

---

## 📞 Compatibilidade

- ✅ **PHP 7.2+**
- ✅ **PostgreSQL**
- ✅ **Sessões PHP**
- ✅ **Mantém compatibilidade com código existente**

---

**Status:** ✅ Arquivo `autenticar.php` criado e documentado
**Data:** 01/12/2024
**Compatível com:** Sistema Blumar existente
