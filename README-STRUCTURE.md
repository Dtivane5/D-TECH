# Tema D-TECH - Estrutura Organizada

## 📁 Nova Estrutura de Pastas

```
D-TECH/
├── assets/                  # Recursos estáticos
│   ├── css/                 # Folhas de estilo
│   │   ├── main.css        # Estilos principais do tema
│   │   ├── woocommerce.css # Estilos do WooCommerce
│   │   └── slider.css      # Estilos do slider
│   ├── js/                  # Scripts JavaScript
│   │   ├── theme.js        # Script principal do tema
│   │   ├── menu.js         # Funcionalidade do menu
│   │   └── woocommerce.js  # Scripts do WooCommerce
│   └── images/             # Imagens do tema
├── templates/              # Templates PHP
│   ├── parts/              # Partes de templates reutilizáveis
│   ├── header.php          # Cabeçalho
│   ├── footer.php          # Rodapé
│   ├── home.php            # Página inicial
│   ├── page.php            # Páginas
│   └── single.php          # Posts individuais
├── admin/                  # Arquivos administrativos
│   ├── css/                # CSS do painel admin
│   ├── js/                 # JavaScript do admin
│   ├── includes/           # Classes e includes
│   ├── custom-functions.php
│   ├── customizer.php
│   └── options.php
├── functions.php           # Funções do tema
├── index.php              # Template principal
├── 404.php                # Página de erro
├── page-full-width.php    # Template de página full width
├── style.css              # Arquivo de estilo principal (WordPress obrigatório)
└── README-STRUCTURE.md    # Este arquivo
```

## 🎨 Organização dos Estilos CSS

### assets/css/main.css
- Estilos principais do tema
- Layout e tipografia
- Navegação e header
- Responsividade

### assets/css/woocommerce.css
- Estilos específicos do WooCommerce
- Carrinho e checkout
- Produtos e categorias
- Efeitos blur e glass morphism

### assets/css/slider.css
- Estilos do slider de imagens
- Animações e transições
- Controles de navegação

## ⚡ Scripts JavaScript

### assets/js/theme.js
- Funcionalidade principal do tema
- Controle do menu responsivo
- Slider básico

### assets/js/menu.js
- Menu superfish
- Navegação dropdown

### assets/js/woocommerce.js
- Efeitos de blur do WooCommerce
- Interações do carrinho

## 🔧 Arquivos de Configuração

### functions.php
- Registra estilos e scripts com os novos caminhos
- Remove dependências desnecessárias
- Configurações do WooCommerce

## 🎯 Benefícios da Nova Estrutura

1. **Organização Lógica**: Arquivos agrupados por função
2. **Manutenibilidade**: Fácil localização e edição
3. **Performance**: CSS e JS otimizados e organizados
4. **Escalabilidade**: Estrutura preparada para crescimento
5. **Padronização**: Segue boas práticas do WordPress

## 🔄 Arquivos Removidos

- Templates de blog não utilizados (archive.php, category.php, etc.)
- CSS duplicados e desnecessários
- JavaScript obsoleto
- Imagens não utilizadas

## 📝 Esquema de Cores

- **Cor Principal**: Azul (#1976d2)
- **Cor Secundária**: Azul claro (#4ea0ce) 
- **Cor de Destaque**: Azul escuro (#016fa0)

## 🚀 Como Usar

1. Todos os caminhos foram atualizados automaticamente
2. O tema continua funcionando normalmente
3. Estilos são carregados via style.css principal
4. Templates usam get_template_part() para a nova estrutura

## 📞 Suporte

Esta estrutura foi otimizada para melhor manutenção e desenvolvimento futuro do tema D-TECH.