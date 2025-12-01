# 🔧 Troubleshooting - Google Translate

## ❌ Problema: "Google Translate ainda não carregou"

### Causa
O widget do Google Translate demora para carregar e não está disponível quando você clica na bandeira.

---

## ✅ Solução Implementada

### Sistema de Retry Automático

A função agora tenta **10 vezes** (com intervalo de 300ms) até conseguir traduzir:

```javascript
function translateTo(lang) {
    var attempts = 0;
    var maxAttempts = 10;

    var tryTranslate = function() {
        var selectField = document.querySelector("select.goog-te-combo");

        if (selectField) {
            // ✅ Widget carregado - traduz
            selectField.value = lang;
            selectField.dispatchEvent(new Event('change', { bubbles: true }));
            console.log('Traduzindo para: ' + lang);
        } else {
            // ⏳ Widget ainda não carregou - tenta novamente
            attempts++;
            if (attempts < maxAttempts) {
                console.log('Tentativa ' + attempts + ' de ' + maxAttempts + '...');
                setTimeout(tryTranslate, 300);
            } else {
                // ❌ Falhou após 10 tentativas
                console.error('Google Translate não carregou.');
                alert('Erro ao carregar tradutor. Recarregue a página.');
            }
        }
    };

    setTimeout(tryTranslate, 100);
}
```

---

## 🎯 Como Funciona Agora

### Linha do Tempo

```
0ms    → Usuário clica na bandeira
100ms  → Tentativa 1
400ms  → Tentativa 2 (se falhou)
700ms  → Tentativa 3 (se falhou)
1000ms → Tentativa 4 (se falhou)
...
3100ms → Tentativa 10 (última)
```

**Total:** Até 3 segundos de tentativas

---

## 🧪 Mensagens no Console

### Sucesso Imediato
```
Traduzindo para: en
```

### Sucesso após Tentativas
```
Tentativa 1 de 10...
Tentativa 2 de 10...
Tentativa 3 de 10...
Traduzindo para: en
```

### Falha Total
```
Tentativa 1 de 10...
Tentativa 2 de 10...
...
Tentativa 10 de 10...
❌ Google Translate não carregou após 10 tentativas.
```

---

## 🔍 Debug Passo a Passo

### 1. Abrir Console do Navegador
```
F12 → Aba Console
```

### 2. Recarregar Página
```
Ctrl + R (ou F5)
```

### 3. Aguardar Carregamento Completo
```
✅ Aguarde até a página carregar 100%
```

### 4. Clicar na Bandeira
```
Clique em 🇺🇸 (Inglês)
```

### 5. Observar Console
```javascript
// Se aparecer:
"Traduzindo para: en"
// ✅ Funcionou!

// Se aparecer:
"Tentativa 1 de 10..."
"Tentativa 2 de 10..."
"Traduzindo para: en"
// ✅ Funcionou após retry

// Se aparecer:
"Tentativa 1 de 10..."
...
"Tentativa 10 de 10..."
"Google Translate não carregou após 10 tentativas."
// ❌ Problema na conexão ou bloqueio
```

---

## 🚨 Problemas Possíveis

### 1. Firewall/Antivirus Bloqueando
**Sintoma:** 10 tentativas falhadas

**Solução:**
- Desabilitar bloqueador de scripts
- Adicionar `translate.google.com` às exceções
- Testar em navegação anônima

---

### 2. Conexão Lenta
**Sintoma:** Várias tentativas antes de funcionar

**Solução:**
- Aumentar `maxAttempts` para 20
- Aumentar intervalo para 500ms

```javascript
var maxAttempts = 20;  // 10 → 20
setTimeout(tryTranslate, 500);  // 300ms → 500ms
```

---

### 3. AdBlock/Privacy Extensions
**Sintoma:** Widget nunca carrega

**Solução:**
- Desabilitar extensões de privacidade
- Adicionar site às exceções
- Testar em modo anônimo

**Extensões conhecidas que bloqueiam:**
- uBlock Origin
- Privacy Badger
- Ghostery
- NoScript

---

### 4. HTTPS vs HTTP
**Sintoma:** Mixed content error

**Verificar:**
```html
<!-- Correto: -->
<script src="//translate.google.com/..."></script>

<!-- Errado: -->
<script src="http://translate.google.com/..."></script>
```

**Solução:** Use `//` (protocolo relativo) já implementado

---

### 5. CSP (Content Security Policy)
**Sintoma:** Console mostra erro de CSP

**Solução:** Adicionar no `.htaccess`:
```apache
Header set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' https://translate.google.com https://translate.googleapis.com; style-src 'self' 'unsafe-inline' https://translate.googleapis.com;"
```

---

## 🔧 Ajustes Opcionais

### Aumentar Tentativas

**Arquivo:** `header.php` e `header_alt.php`

```javascript
var maxAttempts = 20;  // 10 → 20 tentativas
```

### Aumentar Intervalo

```javascript
setTimeout(tryTranslate, 500);  // 300ms → 500ms
```

### Remover Alerta

```javascript
// Comentar esta linha:
// alert('Erro ao carregar tradutor. Recarregue a página.');

// Ou substituir por mensagem mais suave:
console.warn('Tradutor não disponível no momento.');
```

---

## 📊 Tabela de Timeouts

| Tentativas | Intervalo | Tempo Total |
|------------|-----------|-------------|
| 5          | 300ms     | 1.5s        |
| 10         | 300ms     | 3s          |
| 15         | 300ms     | 4.5s        |
| 20         | 300ms     | 6s          |
| 10         | 500ms     | 5s          |
| 20         | 500ms     | 10s         |

---

## 🎯 Testes Recomendados

### Teste 1: Conexão Normal
```
1. Abrir página
2. Aguardar 2 segundos
3. Clicar em bandeira
4. ✅ Deve traduzir imediatamente
```

### Teste 2: Clique Rápido
```
1. Abrir página
2. Clicar IMEDIATAMENTE em bandeira (sem esperar)
3. ✅ Deve tentar múltiplas vezes e traduzir
```

### Teste 3: Conexão Lenta (Simulação)
```
1. F12 → Network → Throttling → Slow 3G
2. Recarregar página
3. Clicar em bandeira
4. ✅ Deve fazer retry e eventualmente traduzir
```

### Teste 4: Offline
```
1. Desconectar internet
2. Recarregar página
3. Clicar em bandeira
4. ❌ Deve mostrar alerta após 10 tentativas
```

---

## 🔍 Verificar se Widget Carregou

### Método 1: Console
```javascript
document.querySelector("select.goog-te-combo")

// Retorna null → Não carregou
// Retorna <select> → Carregou
```

### Método 2: DevTools Elements
```
F12 → Elements → Ctrl+F → "goog-te-combo"

// Se não encontrar: Widget não carregou
// Se encontrar: Widget carregou
```

### Método 3: Ver Widget Oculto
```javascript
// Tornar visível temporariamente
document.getElementById('google_translate_element').style.display = 'block';
```

---

## 🌐 URLs do Google Translate

Verificar se estes domínios estão acessíveis:

1. `translate.google.com`
2. `translate.googleapis.com`
3. `www.gstatic.com/images/branding/product/1x/translate_*`

**Teste no navegador:**
```
https://translate.googleapis.com/translate_a/element.js
```

Se abrir um arquivo .js → ✅ Acessível
Se erro 404/timeout → ❌ Bloqueado

---

## 💡 Alternativa: Fallback para Emoji

Se o Google Translate continuar falhando, usar emojis:

**Arquivo:** `header.php`
```html
<button onclick="setActiveLanguage(this, 'pt')" class="lang_btn active">
    <span style="font-size: 1.5vw;">🇧🇷</span>
</button>
```

**Vantagens:**
- ✅ Não depende de imagens
- ✅ Sempre funciona
- ✅ Sem downloads

**Desvantagens:**
- ⚠️ Pode variar entre sistemas
- ⚠️ Tamanho menos controlável

---

## 📋 Checklist de Troubleshooting

- [ ] Aguardou página carregar completamente?
- [ ] Console mostra erros de CSP ou CORS?
- [ ] Extensões de privacidade/adblock desabilitadas?
- [ ] Conexão com internet estável?
- [ ] Domínios do Google acessíveis?
- [ ] Testou em navegador diferente?
- [ ] Testou em modo anônimo?
- [ ] Widget `#google_translate_element` existe no DOM?
- [ ] Script do Google Translate carregou?
- [ ] Tentativas de retry aparecendo no console?

---

## 🚀 Melhorias Futuras

### 1. Loading Indicator
```javascript
function setActiveLanguage(button, lang) {
    button.classList.add('loading');
    // ... traduzir
    button.classList.remove('loading');
}
```

```css
.lang_btn.loading{
    opacity: 0.5;
    cursor: wait;
    animation: pulse 1s infinite;
}
```

### 2. Cache de Estado
```javascript
// Salvar idioma selecionado
localStorage.setItem('preferredLanguage', lang);

// Carregar ao abrir página
window.onload = function() {
    var savedLang = localStorage.getItem('preferredLanguage');
    if (savedLang && savedLang !== 'pt') {
        translateTo(savedLang);
    }
};
```

### 3. Pré-carregar Widget
```javascript
// Forçar carregamento ao abrir página
window.onload = function() {
    setTimeout(function() {
        var elem = document.getElementById('google_translate_element');
        if (elem) {
            console.log('Google Translate pré-carregado');
        }
    }, 1000);
};
```

---

## ✅ Status Atual

**Retry Automático:** ✅ Implementado
- 10 tentativas
- Intervalo de 300ms
- Tempo total: até 3 segundos
- Alerta caso falhe

**Arquivos Atualizados:**
- [x] `header.php`
- [x] `header_alt.php`

---

**Data:** 01/12/2024
**Versão:** 2.1 (Com Retry)
**Status:** Aguardando teste real
