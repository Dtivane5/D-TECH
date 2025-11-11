# WooCommerce + Elementor Integration - D-TECH Theme

## 🛍️ **Visão Geral**
O tema D-TECH agora possui suporte completo para editar páginas da loja WooCommerce com Elementor, permitindo customização total da experiência de compra.

## ✅ **Páginas Suportadas:**

### 1. **Página da Loja (Shop)**
- **Template:** `woocommerce-elementor.php`
- **Funcionalidade:** Grid de produtos customizável
- **Widgets:** Products grid, filters, categories

### 2. **Página de Produto (Single Product)**
- **Template:** `single-product-elementor.php`
- **Funcionalidade:** Layout de produto personalizado
- **Widgets:** Product images, title, price, add to cart

### 3. **Página do Carrinho (Cart)**
- **Edição:** Direta via Elementor
- **Funcionalidade:** Layout de carrinho customizado
- **Widgets:** Cart table, totals, checkout button

### 4. **Página de Checkout**
- **Edição:** Direta via Elementor
- **Funcionalidade:** Processo de checkout personalizado
- **Widgets:** Billing fields, payment methods, order review

### 5. **Minha Conta (My Account)**
- **Edição:** Direta via Elementor
- **Funcionalidade:** Dashboard do cliente personalizado
- **Widgets:** Account navigation, orders, downloads

## 🎨 **Widgets WooCommerce + Elementor Disponíveis:**

### **Produtos:**
- ✅ Products Grid
- ✅ Product Categories
- ✅ Featured Products
- ✅ Best Selling Products
- ✅ Sale Products
- ✅ Recent Products

### **Produto Individual:**
- ✅ Product Title
- ✅ Product Price
- ✅ Product Images
- ✅ Add to Cart Button
- ✅ Product Description
- ✅ Product Tabs
- ✅ Related Products

### **Carrinho e Checkout:**
- ✅ Cart Page
- ✅ Checkout Page  
- ✅ My Account Page
- ✅ Mini Cart
- ✅ Cart Icon with Counter

## 🚀 **Como Usar:**

### **Método 1: Editar Página da Loja**
```
1. WordPress Admin → Pages → Shop
2. Click "Edit with Elementor"
3. Customize using WooCommerce widgets
4. Publish changes
```

### **Método 2: Criar Nova Página de Loja**
```
1. Pages → Add New
2. Template → "WooCommerce Elementor Shop"
3. Edit with Elementor
4. Set as shop page in WooCommerce settings
```

### **Método 3: Customizar Produtos**
```
1. Products → Select product
2. Click "Edit with Elementor"
3. Use Product widgets
4. Save changes
```

## 🎯 **Templates Específicos:**

### **Shop Page Layout:**
```php
<?php
// Template: woocommerce-elementor.php
// Uso: Página principal da loja
// Features: Grid responsivo, filtros, categorias
?>
```

### **Single Product Layout:**
```php
<?php
// Template: single-product-elementor.php  
// Uso: Página individual do produto
// Features: Galeria, preço, carrinho, tabs
?>
```

## 💅 **Estilos Personalizados D-TECH:**

### **Cores da Loja:**
- **Primary Blue:** #1976d2 (Botões, links)
- **Secondary Blue:** #4ea0ce (Hover effects)
- **Accent Blue:** #0186c3 (Preços, destaques)

### **Grid de Produtos:**
```css
/* Layout responsivo automático */
grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
gap: 30px;

/* Hover effects */
transform: translateY(-5px);
box-shadow: 0 8px 25px rgba(25, 118, 210, 0.15);
```

### **Botões de Compra:**
```css
/* Estilo D-TECH */
background-color: #1976d2;
padding: 12px 24px;
border-radius: 4px;
text-transform: uppercase;
letter-spacing: 0.5px;
transition: all 0.3s ease;

/* Hover effect */
background-color: #0d47a1;
transform: translateY(-2px);
box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
```

## 📱 **Responsividade:**

### **Desktop (>768px):**
- Grid 3-4 colunas
- Layout side-by-side
- Animações completas

### **Tablet (768px):**
- Grid 2 colunas
- Layout adaptado
- Touch-friendly

### **Mobile (<480px):**
- Grid 1 coluna
- Layout vertical
- Elementos otimizados

## ⚙️ **Configuração Avançada:**

### **Habilitar Elementor em Produtos:**
```php
// Já configurado automaticamente
add_post_type_support( 'product', 'elementor' );
```

### **Forçar Suporte WooCommerce:**
```php
// Páginas automaticamente habilitadas:
// - Shop Page ID
// - Cart Page ID  
// - Checkout Page ID
// - My Account Page ID
```

### **Override de Templates:**
```php
// Automático quando Elementor detectado
'single-product.php' → 'single-product-elementor.php'
'archive-product.php' → 'woocommerce-elementor.php'
```

## 🛠️ **Widgets Elementor Pro (Recomendados):**

### **WooCommerce Pro Widgets:**
- ✅ Woo - Products
- ✅ Woo - Add To Cart  
- ✅ Woo - Product Title
- ✅ Woo - Product Price
- ✅ Woo - Product Images
- ✅ Woo - Product Rating
- ✅ Woo - Product Stock
- ✅ Woo - Product Meta
- ✅ Woo - Breadcrumbs
- ✅ Woo - Pages (Cart, Checkout, Account)

## 💡 **Dicas de Uso:**

### **1. Layout de Produtos:**
- Use grid 3-4 colunas no desktop
- Aplique hover effects nas imagens
- Configure lazy loading para performance

### **2. Página de Produto:**
- Galeria grande no lado esquerdo
- Informações no lado direito
- Tabs para descrição/avaliações abaixo

### **3. Carrinho e Checkout:**
- Layout 2 colunas (form | summary)
- Progress bar no checkout
- Botões destacados com cores D-TECH

### **4. Performance:**
- Use imagens otimizadas (WebP)
- Configure cache para produtos
- Minimize widgets por página

## 🔧 **Troubleshooting:**

### **Problema: Widget não aparece**
```
Solução: Verificar se Elementor Pro está ativo
WooCommerce widgets requerem Elementor Pro
```

### **Problema: Layout quebrado**
```
Solução: Verificar template selecionado
Usar "WooCommerce Elementor Shop" ou "Product Elementor"
```

### **Problema: Cores não aplicadas**
```
Solução: Verificar carregamento do elementor.css
Limpar cache do navegador e plugins
```

### **Problema: Responsividade**
```
Solução: Configurar breakpoints no Elementor
Tablet: 768px | Mobile: 480px
```

## 📊 **Performance e SEO:**

### **Otimizações Aplicadas:**
- ✅ Lazy loading automático
- ✅ CSS otimizado para WooCommerce
- ✅ Structured data mantido
- ✅ Meta tags preservadas

### **Dicas SEO:**
- Mantenha títulos H1 únicos
- Use descrições de produto detalhadas  
- Configure breadcrumbs
- Otimize imagens (alt tags)

---

## 🎯 **Próximos Passos:**

1. **Instalar Elementor Pro** (recomendado)
2. **Configurar páginas da loja** com templates D-TECH
3. **Customizar layout** usando widgets WooCommerce
4. **Testar responsividade** em diferentes dispositivos
5. **Otimizar performance** e velocidade

---

**Compatibilidade:** WooCommerce 8.0+, Elementor 3.0+, WordPress 6.0+  
**Última atualização:** Novembro 2025  
**Suporte:** D-TECH Theme Documentation