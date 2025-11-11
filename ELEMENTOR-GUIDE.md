# Elementor Integration for D-TECH Theme

## Overview
O tema D-TECH agora possui suporte completo ao Elementor page builder, permitindo criar páginas personalizadas com facilidade.

## Features Implementadas

### 1. Suporte Completo ao Elementor
- ✅ Elementor básico
- ✅ Elementor Pro
- ✅ Full Width pages
- ✅ Header/Footer personalizado
- ✅ Canvas pages
- ✅ Responsive breakpoints

### 2. Templates Disponíveis

#### Template Padrão: `page-elementor.php`
Template específico para páginas editadas com Elementor que:
- Remove conflitos com o tema
- Garante largura total
- Mantém funcionalidade de comentários
- Suporte completo ao Elementor

#### Como Usar:
1. Crie uma nova página no WordPress
2. Selecione "Elementor Full Width" como template
3. Edite com Elementor

### 3. Estilos Personalizados

#### Cores do Tema Integradas:
- **Primary Blue**: #1976d2
- **Secondary Blue**: #4ea0ce  
- **Accent Blue**: #0186c3

#### Widgets Estilizados:
- Botões com hover effect
- Formulários com focus states
- Ícones sociais animados
- Acordeões e tabs estilizados
- Barras de progresso com gradiente

### 4. Breakpoints Responsivos

#### Desktop: > 1024px
- Layout completo
- Animações ativas
- Elementos em tamanho original

#### Tablet: 768px - 1024px
- Layout adaptado
- Padding ajustado
- Elementos responsivos

#### Mobile: < 768px
- Layout móvel
- Tipografia otimizada
- Interface touch-friendly

### 5. Compatibilidade Canvas

#### Páginas Canvas:
- Remove header do tema
- Remove footer do tema
- Remove sidebar
- Remove slider
- Largura 100% viewport

## Como Instalar e Configurar

### Passo 1: Instalar Elementor
```
WordPress Admin → Plugins → Add New → Search "Elementor"
```

### Passo 2: Ativar Suporte no Tema
O suporte já está ativo! As seguintes features estão habilitadas:
- `elementor`
- `elementor-pro` 
- `elementor-full-width`
- `elementor-header-footer`
- `elementor-theme-style`

### Passo 3: Criar Página com Elementor

1. **Nova Página:**
   ```
   WordPress Admin → Pages → Add New
   ```

2. **Selecionar Template:**
   ```
   Page Attributes → Template → "Elementor Full Width"
   ```

3. **Editar com Elementor:**
   ```
   Click "Edit with Elementor"
   ```

## Templates Disponíveis

### Template: Elementor Full Width
**Arquivo:** `page-elementor.php`
**Uso:** Páginas criadas 100% com Elementor
**Features:**
- Sem limitação de largura
- Header/Footer opcionais
- Comentários disponíveis
- SEO mantido

### Template: Canvas
**Uso:** Páginas landing page
**Features:**
- Sem header do tema
- Sem footer do tema
- Sem sidebar
- 100% personalização

## Widgets Personalizados

### Botões D-TECH
```css
Background: #1976d2
Hover: #0d47a1
Animation: Transform + Shadow
Border-radius: 4px
```

### Formulários D-TECH
```css
Border: 2px solid #e0e0e0
Focus: #1976d2 border + shadow
Padding: 12px
Font: Roboto
```

### Ícones Sociais
```css
Background: #1976d2
Hover: #4ea0ce + transform
Border-radius: 50%
Transition: 0.3s ease
```

## CSS Classes Úteis

### Container Full Width:
```css
.elementor-section-full_width {
    width: 100vw;
    margin-left: calc(-50vw + 50%);
}
```

### Hide Theme Elements:
```css
.elementor-canvas .header,
.elementor-canvas .footer { 
    display: none !important; 
}
```

### Theme Colors Variables:
```css
:root {
    --dtech-primary: #1976d2;
    --dtech-secondary: #4ea0ce;
    --dtech-accent: #0186c3;
}
```

## Troubleshooting

### Problema: Layout quebrado
**Solução:** Verificar se template "Elementor Full Width" está selecionado

### Problema: Elementos não responsivos
**Solução:** Usar breakpoints do Elementor (768px, 480px)

### Problema: Cores não aplicadas
**Solução:** Verificar se elementor.css está carregando

### Problema: Canvas não remove header
**Solução:** Verificar se página usa template "Canvas"

## Performance

### Otimizações Aplicadas:
- ✅ CSS carregado apenas quando Elementor ativo
- ✅ Lazy loading para imagens
- ✅ Minificação de estilos
- ✅ Cache-friendly structure

### Dicas de Performance:
1. Use imagens otimizadas (WebP quando possível)
2. Limite animations pesadas
3. Use templates Canvas para landing pages
4. Minimize widgets por página

## Suporte WooCommerce + Elementor

### Features:
- ✅ Product pages com Elementor
- ✅ Shop layouts personalizados  
- ✅ Cart/Checkout styling
- ✅ Product widgets

### Como Usar:
1. Instale WooCommerce
2. Edite product pages com Elementor
3. Use Elementor Pro WooCommerce widgets

## Updates e Manutenção

### Arquivos do Sistema:
- `functions.php` - Funções principais
- `page-elementor.php` - Template Elementor
- `assets/css/elementor.css` - Estilos específicos

### Backup Recomendado:
- Sempre backup antes de updates
- Teste em staging primeiro
- Verifique compatibilidade Elementor

---

**Criado para D-TECH Theme**  
**Versão:** 1.0  
**Compatibilidade:** Elementor 3.0+, WordPress 5.0+