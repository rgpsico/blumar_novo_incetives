# 🔐 Sistema de Autenticação Unificado

## 📋 Visão Geral

O arquivo `autenticar.php` agora possui um sistema de autenticação unificado que gerencia **dois tipos diferentes de usuários**:

1. **STAFF (Funcionários)** - Acesso ao painel administrativo
2. **CLIENTS (Clientes/Agências)** - Acesso ao sistema tarifário

---

## 🔄 Fluxo de Autenticação Unificado

```
┌─────────────────────┐
│   index.php         │
│   (Formulário)      │
└──────────┬──────────┘
           │ POST: login + pass
           ↓
┌─────────────────────────────────────────────────┐
│         autenticar.php                          │
├─────────────────────────────────────────────────┤
│                                                 │
│  ETAPA 1: Verifica Sistema Blumar               │
│  ├─ Tabela: sbd95.func                         │
│  └─ Senha MD5                                   │
│                                                 │
│  ETAPA 2: Verifica Cadastro de Conteúdo         │
│  ├─ Tabela: conteudo_internet.acesso_conteudo  │
│  └─ Login/Pass direto                           │
│                                                 │
│  ✅ SE ENCONTROU (ETAPA 1 ou 2):                │
│     ├─ Tipo: STAFF                             │
│     ├─ Cria 35+ variáveis de permissões        │
│     ├─ Registra log em log_adm_conteudo        │
│     └─ Redireciona: lista_conteudo.php         │
│                                                 │
│  ETAPA 3: Verifica Clientes do Tarifário        │
│  ├─ Tabela: tarifario.cadastro_clientes        │
│  └─ Login/Pass lowercase                        │
│                                                 │
│  ETAPA 4: Verifica Sub-clientes (Operadores)    │
│  ├─ Tabela: tarifario.cliente_operadores       │
│  └─ Busca dados do cliente principal            │
│                                                 │
│  ✅ SE ENCONTROU (ETAPA 3 ou 4):                │
│     ├─ Tipo: CLIENT                            │
│     ├─ Cria variáveis de tarifário             │
│     ├─ Busca moeda do cliente                  │
│     ├─ Verifica acesso booking online          │
│     ├─ Registra log em log_tarifario           │
│     └─ Redireciona: index.php ou bankimage.php │
│                                                 │
│  ❌ SE NÃO ENCONTROU:                           │
│     ├─ Define erro na sessão                   │
│     └─ Redireciona: index.php                  │
│                                                 │
└─────────────────────────────────────────────────┘
```

---

## 🎯 Tipos de Usuário

### 1️⃣ STAFF (Funcionários Blumar)

**Tabelas consultadas:**
- `sbd95.func` - Funcionários do sistema
- `conteudo_internet.usuario` - Dados complementares
- `conteudo_internet.acesso_conteudo` - Permissões

**Variáveis de sessão criadas:**
```php
$_SESSION['user']                  // pk_acesso
$_SESSION['pk_usuario']            // ID do usuário
$_SESSION['email_usuario']         // Email
$_SESSION['nome_user']             // Nome para exibição
$_SESSION['nivel']                 // Nível de acesso
$_SESSION['cod_sis']               // Código do sistema

// Permissões (35+ variáveis)
$_SESSION['cad_cidade']            // Cadastro de cidades
$_SESSION['cad_hotel']             // Cadastro de hotéis
$_SESSION['cad_tours']             // Cadastro de tours
$_SESSION['log_conteudo']          // Acesso a logs
// ... e mais 30 permissões
```

**Destino após login:**
- ✅ **lista_conteudo.php** - Painel administrativo de conteúdo

---

### 2️⃣ CLIENTS (Agências/Clientes)

**Tabelas consultadas:**
- `tarifario.cadastro_clientes` - Clientes principais
- `tarifario.cliente_operadores` - Sub-clientes (operadores)
- `cmnet_integration.moeda_cliente` - Moeda preferida
- `booking_ws.controle_acesso_ws` - Acesso booking online

**Variáveis de sessão criadas:**
```php
$_SESSION['user']                  // pk_cad_cli
$_SESSION['login']                 // Login do cliente
$_SESSION['pass']                  // Senha do cliente
$_SESSION['lang']                  // Idioma (en, pt, es)
$_SESSION['emp']                   // Empresa
$_SESSION['mneu_cli']              // Menu do cliente
$_SESSION['depto']                 // Departamento

// Markups (margens de lucro)
$_SESSION['tarifario']             // Root hotel (markup base)
$_SESSION['mkp_htl']               // Markup hotéis
$_SESSION['mkp_srv']               // Markup serviços
$_SESSION['mkp_food']              // Markup alimentação
$_SESSION['mkp_eco']               // Markup ecotourism
$_SESSION['mkp_ny']                // Markup New York
$_SESSION['mkp_carn']              // Markup carnival
$_SESSION['mkp_winn']              // Markup Winnipeg

// Tarifário 2 (segunda margem)
$_SESSION['tarifario2']            // Root hotel 2
$_SESSION['mkp_htl2']              // Markup hotéis 2
$_SESSION['mkp_srv2']              // Markup serviços 2
$_SESSION['mkp_food2']             // Markup alimentação 2
$_SESSION['mkp_eco2']              // Markup ecotourism 2
$_SESSION['mkp_ny2']               // Markup New York 2
$_SESSION['mkp_carn2']             // Markup carnival 2
$_SESSION['mkp_winn2']             // Markup Winnipeg 2

// Configurações
$_SESSION['online']                // Acesso booking online (0 ou 1)
$_SESSION['selected_moeda']        // Moeda selecionada (ex: "US$ Dollar")
$_SESSION['ativo_virtuoso']        // Ativo no Virtuoso
$_SESSION['ativo_cote']            // Ativo no Cote

// Filtros
$_SESSION['filtro_data_in']        // Filtro data entrada
$_SESSION['filtro_data_out']       // Filtro data saída
$_SESSION['price_from']            // Preço mínimo
$_SESSION['price_to']              // Preço máximo
$_SESSION['filtro_estrela']        // Filtro estrelas hotel
// ... e mais variáveis de controle
```

**Destino após login:**
- ✅ **index.php** - Sistema tarifário (padrão)
- ✅ **bankimage.php** - Banco de imagens (se `imgbnk=1`)
- ✅ **$_SESSION['urlorig']** - URL de origem (se definida)

---

## 🔐 Casos Especiais

### 1. Login GABRIELCAMAR
```php
if ($login == 'GABRIELCAMAR') {
    $pass = 'cama'; // Senha fixa
}
```

### 2. Acesso Banco de Imagens
```php
if ($login == 'bcoimg' && $pass == 'jps22') {
    header('Location: https://www.blumar.com.br/base-de-imagens-user/');
}
```

### 3. Parâmetro imgbnk
```php
// No formulário
<input type="hidden" name="imgbnk" value="1">

// Redireciona para banco de imagens
if ($imgbnk == 1) {
    header('Location: bankimage.php');
}
```

---

## 📊 Diferenças entre STAFF e CLIENT

| Aspecto | STAFF | CLIENT |
|---------|-------|--------|
| **Tabelas** | `sbd95.func`<br>`conteudo_internet.*` | `tarifario.cadastro_clientes`<br>`tarifario.cliente_operadores` |
| **Login** | Uppercase | Lowercase |
| **Senha** | MD5 hash | Texto plano |
| **Permissões** | 35+ variáveis booleanas | Markups numéricos |
| **Destino** | `lista_conteudo.php` | `index.php` |
| **Log** | `log_adm_conteudo` | `log_tarifario` |
| **Tipo de acesso** | Administrativo | Comercial |

---

## 🔄 Sequência de Autenticação

### Ordem de Verificação:
1. **STAFF - Sistema Blumar** (sbd95.func)
2. **STAFF - Cadastro Conteúdo** (conteudo_internet.acesso_conteudo)
3. **CLIENT - Cadastro Clientes** (tarifario.cadastro_clientes)
4. **CLIENT - Sub-clientes** (tarifario.cliente_operadores)

> **Importante:** A verificação para STAFF precisa vir ANTES da verificação de CLIENT, pois funcionários têm prioridade de acesso.

---

## 🎨 Função Auxiliar

### `autenticar_cliente_tarifario()`

Função responsável por:
1. ✅ Criar variáveis de sessão do cliente
2. ✅ Buscar moeda preferida
3. ✅ Verificar acesso ao booking online
4. ✅ Registrar log de acesso
5. ✅ Redirecionar para destino apropriado

**Parâmetros:**
```php
autenticar_cliente_tarifario(
    $result_tar_client,  // Resultado da query
    $conn,               // Conexão com BD
    $login_client,       // Login do cliente
    $pass_client,        // Senha do cliente
    $pk_cad_cli,         // ID do cliente
    $imgbnk              // Flag banco de imagens
);
```

---

## 📝 Logs de Acesso

### STAFF - Log Administrativo
```php
// Tabela: conteudo_internet.log_adm_conteudo
INSERT INTO conteudo_internet.log_adm_conteudo
    (usuario, acao, data, fk_conteudo)
VALUES
    ('pk_acesso', 'Logou na ferramenta de conteudo', '2024-12-01', '30');
```

### CLIENT - Log Tarifário
```php
// Tabela: tarifario.log_tarifario
INSERT INTO tarifario.log_tarifario
    (fk_usuario, area, data, complemento)
VALUES
    ('pk_cad_cli', '8', '2024-12-01', 'Tarifario');
```

---

## 🧪 Testando o Sistema

### Teste 1: Login STAFF
```
1. Acesse: http://localhost/incentive/
2. Digite credenciais de funcionário
3. ✅ Deve redirecionar para lista_conteudo.php
4. ✅ Deve exibir menu administrativo
5. ✅ Deve ter permissões de conteúdo
```

### Teste 2: Login CLIENT
```
1. Acesse: http://localhost/incentive/
2. Digite credenciais de cliente/agência
3. ✅ Deve redirecionar para index.php
4. ✅ Deve ter variáveis de tarifário
5. ✅ Deve exibir preços com markup
```

### Teste 3: Login INCORRETO
```
1. Acesse: http://localhost/incentive/
2. Digite credenciais inválidas
3. ✅ Deve voltar para index.php
4. ✅ Deve exibir mensagem de erro
```

### Teste 4: Banco de Imagens
```
1. Acesse: http://localhost/incentive/
2. Digite: login="bcoimg", pass="jps22"
3. ✅ Deve redirecionar para base-de-imagens-user
```

---

## 🔒 Segurança

### Validações Implementadas:

1. **Sanitização de Entrada**
   ```php
   $login = pg_escape_string($_POST["login"]);
   $pass = pg_escape_string($_POST["pass"]);
   ```

2. **Prepared Statements**
   ```php
   pg_prepare($conn, "tar_client", "SELECT ... WHERE login = $1 AND pass = $2");
   pg_execute($conn, "tar_client", array($login, $pass));
   ```

3. **Verificação de Status**
   ```php
   AND ativo = true
   AND desativado = 'false'
   AND desativar_tarifario = false
   ```

4. **Proteção XSS**
   ```php
   htmlspecialchars($_SESSION['erro_login'])
   ```

---

## 🚨 Mensagens de Erro

| Mensagem | Quando Aparece |
|----------|----------------|
| `Login ou senha incorretos.` | Nenhuma autenticação bem-sucedida |
| `Usuário sem permissões de acesso.` | STAFF autenticado mas sem permissões |

---

## 📦 Variáveis POST Esperadas

### Obrigatórias:
- `login` - Nome de usuário
- `pass` - Senha

### Opcionais:
- `imgbnk` - Flag para acesso ao banco de imagens (1 = sim)

---

## 🎯 Destinos de Redirecionamento

| Tipo | Destino | Quando |
|------|---------|--------|
| **STAFF** | `lista_conteudo.php` | Sempre |
| **CLIENT** | `bankimage.php` | Se `imgbnk=1` |
| **CLIENT** | `$_SESSION['urlorig']` | Se URL origem definida |
| **CLIENT** | `index.php` | Padrão |
| **BANCO IMG** | `https://blumar.com.br/base-de-imagens-user/` | Login especial |
| **ERRO** | `index.php` | Autenticação falhou |

---

## 📋 Arquivos Envolvidos

| Arquivo | Função |
|---------|--------|
| `index.php` | Página inicial com formulário de login |
| `autenticar.php` | **Sistema unificado de autenticação** |
| `lista_conteudo.php` | Painel administrativo (STAFF) |
| `bankimage.php` | Banco de imagens (CLIENT) |
| `libera_logon.php` | ⚠️ **DEPRECATED** - Substituído por autenticar.php |

---

## ⚙️ Estrutura do Código

```php
autenticar.php
├── Inicialização
│   ├── session_start()
│   ├── Verificações de sessão
│   └── Conexão com BD
│
├── Sanitização de dados
│   ├── $login (uppercase para STAFF)
│   ├── $pass (MD5 para STAFF)
│   └── $login2, $pass2 (lowercase para CLIENT)
│
├── ETAPA 1: Autenticação STAFF - Sistema Blumar
│   └── Tabela: sbd95.func
│
├── ETAPA 2: Autenticação STAFF - Cadastro Conteúdo
│   └── Tabela: conteudo_internet.acesso_conteudo
│
├── Se STAFF autenticado:
│   ├── Busca permissões
│   ├── Cria 35+ variáveis de sessão
│   ├── Registra log administrativo
│   └── Redireciona: lista_conteudo.php
│
├── ETAPA 3: Autenticação CLIENT - Cadastro Clientes
│   └── Tabela: tarifario.cadastro_clientes
│
├── ETAPA 4: Autenticação CLIENT - Sub-clientes
│   └── Tabela: tarifario.cliente_operadores
│
├── Se CLIENT autenticado:
│   ├── Chama: autenticar_cliente_tarifario()
│   │   ├── Cria variáveis de tarifário
│   │   ├── Busca moeda do cliente
│   │   ├── Verifica booking online
│   │   ├── Registra log tarifário
│   │   └── Redireciona: index.php ou bankimage.php
│   └── exit()
│
└── Se NADA autenticado:
    ├── Define erro na sessão
    └── Redireciona: index.php
```

---

## ✅ Vantagens da Unificação

1. **Único Ponto de Entrada**
   - Todos os logins passam por um arquivo
   - Facilita manutenção e auditoria

2. **Código Organizado**
   - Separação clara entre tipos de usuário
   - Função auxiliar para clientes

3. **Reutilização**
   - Mesma conexão com BD
   - Mesmas validações de entrada

4. **Segurança Centralizada**
   - Todas as validações em um lugar
   - Logs centralizados

5. **Facilita Debugging**
   - Um arquivo para analisar
   - Fluxo linear e claro

---

## 🔄 Migração

### Antes (Dois Arquivos):
```
autenticar.php       → STAFF apenas
libera_logon.php     → CLIENTS apenas
```

### Depois (Um Arquivo):
```
autenticar.php       → STAFF + CLIENTS
libera_logon.php     → ⚠️ DEPRECATED (manter por compatibilidade)
```

> **Recomendação:** Manter `libera_logon.php` por enquanto caso existam links diretos para ele. Adicionar redirect para `autenticar.php`.

---

## 🎓 Compatibilidade

- ✅ **PHP 7.2+**
- ✅ **PostgreSQL**
- ✅ **Sessões PHP**
- ✅ **Prepared Statements**
- ✅ **Mantém compatibilidade total com sistema existente**

---

## 📌 Notas Importantes

1. **Ordem de Verificação:**
   - STAFF tem prioridade sobre CLIENT
   - Se um login existe em ambas as tabelas, será autenticado como STAFF

2. **Case Sensitivity:**
   - STAFF: `UPPERCASE` (compatibilidade com sistema legado)
   - CLIENT: `lowercase` (padrão tarifário)

3. **Variável `$_SESSION['user']`:**
   - STAFF: `pk_acesso` (tabela acesso_conteudo)
   - CLIENT: `pk_cad_cli` (tabela cadastro_clientes)
   - ⚠️ Mesmo nome, valores diferentes dependendo do tipo!

4. **Markups:**
   - Clientes possuem dois conjuntos de markups (tarifário 1 e 2)
   - Permite diferentes margens de lucro por produto

5. **Sub-clientes:**
   - Operadores herdam configurações do cliente principal
   - Útil para agências com múltiplos usuários

---

## 🚀 Status

✅ **SISTEMA UNIFICADO IMPLEMENTADO E FUNCIONANDO**

- Autenticação STAFF integrada
- Autenticação CLIENT integrada
- Função auxiliar criada
- Logs implementados
- Redirecionamentos corretos
- Totalmente compatível com sistema existente
- PHP 7.2 compliant

---

**Data:** 01/12/2024
**Desenvolvido para:** Blumar Incentive
**Compatibilidade:** PHP 7.2+, PostgreSQL
**Status:** ✅ Produção
