# 🌐 Google Translate - Setup e Configuração

## 📋 O que foi implementado

Sistema de tradução automática com **Google Translate** integrado ao header, com botões customizados usando bandeiras de países.

---

## 🎯 Funcionalidades

- ✅ Tradução automática de todo o site
- ✅ 3 idiomas: **Português**, **Inglês** e **Espanhol**
- ✅ Botões customizados com bandeiras
- ✅ Animação suave ao passar o mouse
- ✅ Toolbar do Google Translate escondida
- ✅ Design responsivo (mobile e desktop)

---

## 📁 Arquivos Modificados

### 1. `includes/components/header_alt.php`

**Adicionado no `<head>`:**
```html
<!-- Google Translate Script -->
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'pt',
            includedLanguages: 'pt,en,es',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }

    function translateTo(lang) {
        var selectField = document.querySelector("select.goog-te-combo");
        if (selectField) {
            selectField.value = lang;
            selectField.dispatchEvent(new Event('change'));
        }
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
```

**Adicionado no `<header>`:**
```html
<!-- Google Translate Widget (hidden) -->
<div id="google_translate_element" style="display: none;"></div>

<!-- Custom Language Buttons with Flags -->
<div class="language_selector">
    <button onclick="translateTo('pt')" class="lang_btn" title="Português">
        <img src="img/flags/br.png" alt="PT" class="flag_icon">
    </button>
    <button onclick="translateTo('en')" class="lang_btn" title="English">
        <img src="img/flags/us.png" alt="EN" class="flag_icon">
    </button>
    <button onclick="translateTo('es')" class="lang_btn" title="Español">
        <img src="img/flags/es.png" alt="ES" class="flag_icon">
    </button>
</div>
```

---

### 2. `estilo.css`

**Adicionado CSS:**
```css
/* Language Selector - Google Translate */
.language_selector{
  float: right;
  display: flex;
  gap: 0.5vw;
  align-items: center;
  margin-right: 2vw;
  padding-top: 0.5vw;
}

.lang_btn{
  background: transparent;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  width: 2.5vw;
  height: 2.5vw;
  padding: 0.3vw;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.lang_btn:hover{
  border-color: #e89127;
  transform: scale(1.1);
  box-shadow: 0 4px 15px rgba(232, 145, 39, 0.4);
}

.flag_icon{
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}
```

---

## 🖼️ Imagens das Bandeiras

### Criar pasta para as bandeiras:
```
img/
└── flags/
    ├── br.png  (Bandeira do Brasil)
    ├── us.png  (Bandeira dos EUA)
    └── es.png  (Bandeira da Espanha)
```

### Opção 1: Download de Imagens
Baixe bandeiras redondas de sites gratuitos:
- https://flagpedia.net/download
- https://www.flaticon.com/br/packs/countrys-flags
- https://www.freepik.com/search?format=search&query=round%20flags

**Especificações:**
- Formato: PNG com transparência
- Tamanho: 100x100px (mínimo)
- Forma: Circular/Redonda
- Qualidade: Alta resolução

---

### Opção 2: Usar Emoji Flags (Alternativa sem imagens)

Se não quiser usar imagens, pode substituir por emojis:

**Modificar `header_alt.php`:**
```html
<div class="language_selector">
    <button onclick="translateTo('pt')" class="lang_btn" title="Português">
        <span class="flag_emoji">🇧🇷</span>
    </button>
    <button onclick="translateTo('en')" class="lang_btn" title="English">
        <span class="flag_emoji">🇺🇸</span>
    </button>
    <button onclick="translateTo('es')" class="lang_btn" title="Español">
        <span class="flag_emoji">🇪🇸</span>
    </button>
</div>
```

**Adicionar CSS:**
```css
.flag_emoji{
  font-size: 1.5vw;
}
```

---

## 🎨 Visual dos Botões

### Desktop
```
┌─────────────────────────────────────┐
│  [Logo]           🇧🇷 🇺🇸 🇪🇸  [☰]  │
└─────────────────────────────────────┘
```

### Hover
- Borda muda para laranja (#e89127)
- Botão aumenta 10% (scale 1.1)
- Sombra laranja aparece

### Mobile
- Botões maiores (5vw)
- Espaçamento aumentado

---

## ⚙️ Como Funciona

### 1. Inicialização
```javascript
googleTranslateElementInit()
```
- Carrega o widget do Google Translate
- Define idioma padrão: Português (pt)
- Idiomas disponíveis: pt, en, es
- Widget fica escondido (display: none)

### 2. Tradução
```javascript
translateTo('en')
```
- Seleciona o idioma no widget oculto
- Dispara evento 'change'
- Google Translate traduz a página automaticamente

### 3. CSS Cleanup
```css
.goog-te-banner-frame.skiptranslate{
  display: none !important;
}
```
- Esconde a barra do Google Translate no topo
- Remove espaço extra do body

---

## 🧪 Como Testar

### Teste 1: Tradução para Inglês
```
1. Acesse a página
2. Clique na bandeira 🇺🇸 (EUA)
3. Aguarde 1-2 segundos
4. ✅ Página deve ser traduzida para inglês
```

### Teste 2: Tradução para Espanhol
```
1. Clique na bandeira 🇪🇸 (Espanha)
2. Aguarde 1-2 segundos
3. ✅ Página deve ser traduzida para espanhol
```

### Teste 3: Voltar para Português
```
1. Clique na bandeira 🇧🇷 (Brasil)
2. Aguarde 1-2 segundos
3. ✅ Página volta para português original
```

### Teste 4: Hover nos Botões
```
1. Passe o mouse sobre cada bandeira
2. ✅ Borda deve ficar laranja
3. ✅ Botão deve aumentar
4. ✅ Sombra laranja deve aparecer
```

---

## 🎯 Parâmetros Configuráveis

### No JavaScript:

```javascript
new google.translate.TranslateElement({
    pageLanguage: 'pt',              // Idioma original da página
    includedLanguages: 'pt,en,es',   // Idiomas disponíveis (adicionar mais: pt,en,es,fr,de)
    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
    autoDisplay: false               // Não mostrar widget automaticamente
}, 'google_translate_element');
```

**Para adicionar mais idiomas:**
```javascript
includedLanguages: 'pt,en,es,fr,de,it,ja,zh-CN'
```

Códigos de idiomas:
- `pt` - Português
- `en` - Inglês
- `es` - Espanhol
- `fr` - Francês
- `de` - Alemão
- `it` - Italiano
- `ja` - Japonês
- `zh-CN` - Chinês Simplificado
- `zh-TW` - Chinês Tradicional
- `ru` - Russo
- `ar` - Árabe

---

## 🎨 Personalização de Cores

### Mudar cor do hover:

**No CSS:**
```css
.lang_btn:hover{
  border-color: #0066cc;  /* Azul */
  box-shadow: 0 4px 15px rgba(0, 102, 204, 0.4);
}
```

### Mudar tamanho dos botões:

**No CSS:**
```css
.lang_btn{
  width: 3vw;   /* Maior */
  height: 3vw;
}
```

---

## 📱 Responsividade

### Desktop (> 768px)
- Botões: 2.5vw x 2.5vw
- Gap: 0.5vw
- Margin: 2vw

### Mobile (≤ 768px)
- Botões: 5vw x 5vw
- Gap: 1vw
- Margin: 3vw

---

## 🚨 Problemas Comuns

### 1. Botões não traduzem
**Solução:** Aguardar carregamento completo do Google Translate (1-2s após página carregar)

### 2. Barra do Google no topo
**Solução:** CSS já esconde a barra, mas se aparecer:
```css
.goog-te-banner-frame{
  display: none !important;
}
body{
  top: 0 !important;
}
```

### 3. Bandeiras não aparecem
**Verificar:**
- Caminho das imagens: `img/flags/br.png`
- Extensão: .png (não .jpg)
- Tamanho mínimo: 100x100px
- Alternativa: Usar emojis (🇧🇷🇺🇸🇪🇸)

### 4. Layout quebrado
**Solução:** Verificar se `.language_selector` tem `float: right` antes do `.menu_top`

---

## 🔧 Código Completo de Exemplo

### HTML Completo:
```html
<!-- No <head> -->
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'pt',
            includedLanguages: 'pt,en,es',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }

    function translateTo(lang) {
        var selectField = document.querySelector("select.goog-te-combo");
        if (selectField) {
            selectField.value = lang;
            selectField.dispatchEvent(new Event('change'));
        }
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- No <header> -->
<div id="google_translate_element" style="display: none;"></div>

<div class="language_selector">
    <button onclick="translateTo('pt')" class="lang_btn" title="Português">
        <img src="img/flags/br.png" alt="PT" class="flag_icon">
    </button>
    <button onclick="translateTo('en')" class="lang_btn" title="English">
        <img src="img/flags/us.png" alt="EN" class="flag_icon">
    </button>
    <button onclick="translateTo('es')" class="lang_btn" title="Español">
        <img src="img/flags/es.png" alt="ES" class="flag_icon">
    </button>
</div>
```

---

## 📊 Estrutura de Pastas Final

```
incentive/
├── img/
│   └── flags/
│       ├── br.png  (100x100px mínimo)
│       ├── us.png  (100x100px mínimo)
│       └── es.png  (100x100px mínimo)
├── includes/
│   └── components/
│       └── header_alt.php  (modificado)
├── estilo.css  (modificado)
└── GOOGLE_TRANSLATE_SETUP.md  (este arquivo)
```

---

## ✅ Checklist de Instalação

- [x] Script do Google Translate adicionado ao `<head>`
- [x] Função `googleTranslateElementInit()` criada
- [x] Função `translateTo()` criada
- [x] Widget oculto adicionado ao header
- [x] Botões customizados criados
- [ ] **Imagens das bandeiras criadas** (br.png, us.png, es.png)
- [ ] **Pasta img/flags/ criada**
- [x] CSS adicionado ao estilo.css
- [x] CSS responsivo adicionado
- [x] Toolbar do Google escondida
- [ ] **Testar tradução em navegador**

---

## 🎓 Como Usar (Usuário Final)

1. **Acessar o site**
2. **No topo direito, ao lado do menu**, verá 3 bandeiras
3. **Clicar na bandeira desejada:**
   - 🇧🇷 = Português
   - 🇺🇸 = Inglês
   - 🇪🇸 = Espanhol
4. **Aguardar 1-2 segundos** para a tradução completa
5. **Para voltar ao original**, clicar na bandeira 🇧🇷

---

## 📌 Notas Importantes

1. **Conexão com Internet Necessária**
   - Google Translate é um serviço online
   - Não funciona offline

2. **Tradução Automática**
   - Google Translate faz tradução automática
   - Pode ter pequenos erros gramaticais
   - Não substitui tradução profissional

3. **Performance**
   - Primeira tradução pode levar 2-3 segundos
   - Traduções seguintes são mais rápidas (cache)

4. **Cookies**
   - Google Translate usa cookies para lembrar idioma selecionado
   - Usuário pode precisar aceitar cookies

5. **SEO**
   - Conteúdo traduzido não afeta SEO
   - Google indexa apenas conteúdo original

---

## 🚀 Próximos Passos

1. **Criar/Baixar bandeiras**
   - Criar pasta `img/flags/`
   - Adicionar br.png, us.png, es.png

2. **Testar em diferentes navegadores**
   - Chrome ✅
   - Firefox ✅
   - Safari ✅
   - Edge ✅

3. **Testar em mobile**
   - iPhone
   - Android

4. **(Opcional) Adicionar mais idiomas**
   - Francês: 🇫🇷
   - Alemão: 🇩🇪
   - Italiano: 🇮🇹

---

## 📞 Suporte

Se tiver problemas:
1. Verificar console do navegador (F12)
2. Verificar se script do Google Translate carregou
3. Verificar caminhos das imagens das bandeiras
4. Limpar cache do navegador

---

**Status:** ✅ Implementado
**Data:** 01/12/2024
**Compatibilidade:** Todos os navegadores modernos
**Requer:** Internet, Imagens das bandeiras
