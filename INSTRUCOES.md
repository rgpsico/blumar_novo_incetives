# 📘 Instruções - Projeto Incentive (PHP 7.2)

## 🎯 Visão Geral

Este projeto foi transformado de HTML estático para PHP modular, facilitando a manutenção e expansão. Todas as páginas HTML foram convertidas para PHP e o código foi dividido em componentes reutilizáveis.

## 📁 Estrutura do Projeto

```
incentive/
├── config.php                     # ⚙️ Configurações do projeto
├── index.php                      # 🏠 Página inicial
├── about.php                      # ℹ️ Sobre nós
├── brazil.php                     # 🇧🇷 Brasil
├── our_commit.php                 # 🌱 Nosso compromisso
├── .htaccess                      # 🔧 Configurações Apache
│
├── includes/
│   ├── components/                # 🧩 Componentes reutilizáveis
│   │   ├── header.php            # Cabeçalho padrão
│   │   ├── header_alt.php        # Cabeçalho com fundo azul
│   │   └── footer.php            # Rodapé
│   │
│   ├── sections/                  # 📦 Seções das páginas
│   │   ├── login_barra.php
│   │   ├── video_banner.php
│   │   └── ... (14 sections)
│   │
│   ├── _template_page.php        # 📄 Template para novas páginas
│   └── _template_section.php     # 📄 Template para novas sections
│
├── img/                           # 🖼️ Imagens
├── estilo.css                     # 🎨 Estilos
└── *.js                          # ⚡ Scripts JavaScript
```

## 🚀 Como Usar

### Acessar o Projeto

Acesse pelo navegador:
```
http://localhost/incentive/
```

As URLs agora funcionam sem extensão `.php`:
- ✅ `http://localhost/incentive/about`
- ✅ `http://localhost/incentive/brazil`
- ✅ `http://localhost/incentive/our_commit`

## 📝 Criar Nova Página

### Passo 1: Copiar o Template
```bash
cp includes/_template_page.php nova_pagina.php
```

### Passo 2: Editar a Nova Página
```php
<?php
require_once 'config.php';
$page_title = 'Minha Nova Página';

// Escolha o header:
// header.php = transparente (como a home)
// header_alt.php = fundo azul (como about, brazil)
include_component('header'); // ou 'header_alt'
?>

<?php include_section('login_barra'); ?>
<?php include_section('minha_nova_section'); ?>

<?php include_component('footer'); ?>
```

### Passo 3: Adicionar ao Menu
Edite o arquivo `config.php` e adicione no array `$menu_items`:
```php
$menu_items = array(
    // ... itens existentes
    array('url' => 'nova_pagina.php', 'label' => 'Nova Página')
);
```

## 📦 Criar Nova Section

### Passo 1: Copiar o Template
```bash
cp includes/_template_section.php includes/sections/minha_section.php
```

### Passo 2: Editar a Section
```php
<section id="minha_section">
    <div class="container">
        <div class="line"></div>
        <h2>Título da Minha Section</h2>
        <p>Conteúdo aqui...</p>
    </div>
</section>
```

### Passo 3: Incluir na Página
```php
<?php include_section('minha_section'); ?>
```

## ⚙️ Arquivo config.php

O arquivo `config.php` centraliza todas as configurações:

```php
// Constantes importantes
define('SITE_NAME', 'Incentive');
define('BASE_URL', 'http://localhost/incentive/');
define('COMPANY_NAME', 'Blumar');
define('COMPANY_EMAIL', 'operacao@blumar.com.br');

// Menu de navegação
$menu_items = array(
    array('url' => 'index.php', 'label' => 'Home'),
    array('url' => 'about.php', 'label' => 'About Us'),
    // ... adicione mais itens aqui
);
```

## 🔒 Segurança

O arquivo `.htaccess` já está configurado com:
- ✅ Proteção contra acesso direto ao `config.php`
- ✅ Proteção do diretório `includes/`
- ✅ Headers de segurança (XSS, Clickjacking, etc)
- ✅ URLs amigáveis (sem .php)
- ✅ Cache de arquivos estáticos
- ✅ Compressão GZIP

## 🛠️ Funções Helper

### include_section()
Inclui uma section do diretório `includes/sections/`
```php
<?php include_section('video_banner'); ?>
```

### include_component()
Inclui um component do diretório `includes/components/`
```php
<?php include_component('header'); ?>
```

## 📋 Checklist de Conversão

✅ Estrutura de diretórios criada
✅ arquivo config.php criado
✅ Header e footer componentizados
✅ Todas as sections separadas
✅ index.php convertido
✅ about.php convertido
✅ brazil.php convertido
✅ our_commit.php convertido
✅ .htaccess configurado
✅ Templates criados
✅ Documentação completa

## 🔄 Migração de HTML para PHP

Os arquivos antigos HTML ainda existem, mas agora você deve usar os arquivos PHP:

| Arquivo Antigo | Arquivo Novo | Status |
|---------------|--------------|---------|
| index.html | index.php | ✅ Convertido |
| about.html | about.php | ✅ Convertido |
| brazil.html | brazil.php | ✅ Convertido |
| our_commit.html | our_commit.php | ✅ Convertido |

**Nota:** Você pode deletar os arquivos `.html` antigos após testar as páginas PHP.

## 🐛 Solução de Problemas

### Página em branco?
Verifique se o PHP 7.2 está instalado:
```bash
php -v
```

### Erro 404 nas URLs sem .php?
Verifique se o `mod_rewrite` está habilitado no Apache:
```bash
# No Laragon, geralmente já vem habilitado
# Verifique no arquivo httpd.conf se esta linha está descomentada:
LoadModule rewrite_module modules/mod_rewrite.so
```

### Sections não aparecem?
Verifique se o arquivo existe em `includes/sections/` e se o nome está correto.

### Estilos não carregam?
Verifique se o caminho do CSS está correto. O `estilo.css` deve estar na raiz do projeto.

## 📚 Próximos Passos

1. **Testar todas as páginas** no navegador
2. **Deletar arquivos HTML antigos** (após confirmar que tudo funciona)
3. **Adicionar novas funcionalidades** conforme necessário
4. **Implementar sistema de login** para a área restrita
5. **Conectar com banco de dados** se necessário

## 💡 Dicas

- Use o header padrão (`header.php`) para páginas com fundo transparente
- Use o header alternativo (`header_alt.php`) para páginas com fundo azul
- Sempre use `htmlspecialchars()` ao exibir dados de usuário para evitar XSS
- Mantenha as sections pequenas e focadas em uma única funcionalidade
- Adicione comentários no código para facilitar manutenção futura

## 📞 Suporte

Para dúvidas sobre PHP 7.2, consulte:
- Documentação oficial: https://www.php.net/manual/pt_BR/
- Funções descontinuadas: https://www.php.net/manual/pt_BR/migration72.php

---

**Desenvolvido para Blumar Incentive**
*Estrutura modular e organizada para facilitar manutenção e expansão*
