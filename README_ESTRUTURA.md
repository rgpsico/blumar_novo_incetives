# Projeto Incentive - Blumar
## Estrutura PHP 7.2

### Estrutura de Diretórios

```
incentive/
├── config.php                          # Configurações gerais do projeto
├── index.php                           # Página inicial
├── about.php                           # Página About Us
├── brazil.php                          # Página Brazil
├── our_commit.php                      # Página Our Commitment
│
├── includes/
│   ├── components/                     # Componentes reutilizáveis
│   │   ├── header.php                  # Cabeçalho padrão
│   │   ├── header_alt.php             # Cabeçalho alternativo (fundo azul)
│   │   └── footer.php                  # Rodapé
│   │
│   └── sections/                       # Seções das páginas
│       ├── login_barra.php            # Barra de login
│       ├── video_banner.php           # Banner com vídeo
│       ├── we_believe.php             # Seção We Believe
│       ├── leading_dmc.php            # Seção Leading DMC
│       ├── creation_magic.php         # Seção Creating Magic
│       ├── beyond.php                 # Seção Beyond
│       ├── why_blumar.php             # Seção Why Blumar
│       ├── about_title.php            # Título da página About
│       ├── about_bio.php              # Bio da página About
│       ├── about_journey.php          # Timeline da página About
│       ├── brazil.php                 # Seção Brazil (título)
│       ├── brazil_info.php            # Informações do Brasil
│       ├── our_commit_content.php     # Conteúdo Our Commitment
│       └── tomorrow_air.php           # Seção Tomorrow Air
│
├── img/                                # Imagens
├── estilo.css                          # Estilos CSS
├── script.js                           # Scripts JavaScript
├── script_drag.js                      # Script para drag
└── video.js                            # Script para vídeo
```

### Arquivos Principais

#### config.php
Contém todas as configurações do projeto:
- Constantes do site (nome, URL, idioma)
- Paths dos diretórios
- Informações da empresa
- Menu de navegação
- Funções helper para incluir sections e components

#### Páginas PHP
Cada página PHP segue o padrão:
1. Inclui o `config.php`
2. Define o título da página
3. Inclui o header (normal ou alternativo)
4. Inclui as sections necessárias
5. Inclui o footer

### Funções Helper

**include_section($section_name)**
- Inclui uma seção do diretório `includes/sections/`
- Exemplo: `include_section('video_banner');`

**include_component($component_name)**
- Inclui um componente do diretório `includes/components/`
- Exemplo: `include_component('header');`

### Como Usar

#### Criar uma nova página:

```php
<?php
require_once 'config.php';
$page_title = 'Título da Página';
include_component('header'); // ou 'header_alt'
?>

<?php include_section('nome_da_secao'); ?>

<?php include_component('footer'); ?>
```

#### Criar uma nova seção:

1. Crie um arquivo em `includes/sections/nome_secao.php`
2. Adicione o HTML da seção
3. Inclua na página usando `include_section('nome_secao');`

### Compatibilidade

- **PHP Version:** 7.2+
- **Servidor:** Apache/Nginx com mod_rewrite
- **Encoding:** UTF-8

### Melhorias Implementadas

1. **Modularização:** Código dividido em componentes reutilizáveis
2. **Segurança:** Uso de `htmlspecialchars()` para evitar XSS
3. **Manutenibilidade:** Fácil adicionar/remover sections
4. **Organização:** Estrutura clara de diretórios
5. **Configuração centralizada:** Todas as configs em um único arquivo

### Próximos Passos Sugeridos

- [ ] Implementar sistema de autenticação para a área de login
- [ ] Criar um painel administrativo
- [ ] Adicionar conexão com banco de dados
- [ ] Implementar sistema de templates mais avançado
- [ ] Adicionar suporte multilíngue
- [ ] Criar arquivo .htaccess para URLs amigáveis
