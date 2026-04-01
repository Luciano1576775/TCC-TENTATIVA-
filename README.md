# Sistema de Gestão Imobiliária - TCC

## 📋 Descrição do Projeto

Sistema completo de gerenciamento de venda e locação de imóveis desenvolvido para Trabalho de Conclusão de Curso (TCC). O projeto é uma plataforma moderna e responsiva para uma imobiliária, permitindo o gerenciamento de imóveis, usuários e contatos.

## ✨ Funcionalidades

### 🔐 Sistema de Usuários
- Cadastro de usuários (clientes)
- Login e logout
- Diferenciação entre administrador e usuário comum
- Sessões seguras

### 🏠 Imóveis
- Cadastro completo de imóveis (título, preço, tipo, descrição, imagens)
- Listagem de imóveis com filtros
- Filtro por tipo (venda/aluguel)
- Filtro por cidade, faixa de preço, quartos, etc.
- Página de detalhes do imóvel
- Imóveis em destaque
- Sistema de status (disponível, vendido, alugado)

### 🧑‍💼 Painel Administrativo
- Dashboard com estatísticas
- CRUD completo de imóveis (adicionar, editar, excluir)
- Gerenciamento de usuários
- Visualização e gerenciamento de mensagens de contato
- Atualização de status de imóveis

### 💬 Contato
- Formulário de contato na página pública
- Formulário de interesse nos detalhes do imóvel
- Gerenciamento de mensagens no admin

### 🎨 Frontend
- Interface moderna e responsiva
- Design profissional para imobiliária
- Animações suaves
- Totalmente focado em imóveis

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 7.4+
- **Frontend:** HTML5, CSS3, JavaScript ES6+
- **Banco de Dados:** MySQL/MariaDB
- **Servidor:** Apache (XAMPP/WAMP) ou PHP Built-in Server
- **Bibliotecas:** Font Awesome 6, Google Fonts (Poppins)

## 📁 Estrutura do Projeto

```
├── admin/                    # Painel administrativo
│   ├── cadastrar_imovel.php  # Formulário de novo imóvel
│   ├── cadastrar_usuario.php # Formulário de novo usuário
│   ├── contatos.php          # Gerenciar mensagens
│   ├── css/
│   │   └── admin.css         # Estilos do admin
│   ├── dashboard.php         # Página principal admin
│   ├── editar_imovel.php     # Editar imóvel
│   ├── editar_usuario.php    # Editar usuário
│   ├── excluir_*.php         # Arquivos de exclusão
│   ├── imoveis.php           # Listar imóveis
│   ├── login.php             # Login admin
│   ├── logout.php            # Logout
│   └── usuarios.php          # Gerenciar usuários
├── app/
│   ├── controllers/          # Lógica de controle
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   └── SiteController.php
│   └── models/               # Modelos de dados
│       ├── Contato.php
│       ├── Imovel.php
│       └── User.php
├── config/
│   └── db.php                # Configuração do banco
├── database/
│   └── imobiliaria.sql       # Schema do banco de dados
├── public/                   # Área pública do site
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css      # Estilos principais
│   │   └── js/
│   │       └── script.js      # JavaScript
│   ├── uploads/               # Imagens de imóveis
│   ├── cadastro.php           # Cadastro de usuário
│   ├── contato.php            # Página de contato
│   ├── detalhes.php           # Detalhes do imóvel
│   ├── imoveis.php            # Listagem de imóveis
│   ├── index.php              # Página inicial
│   ├── login.php              # Login
│   └── logout.php             # Logout
├── database/
│   └── imobiliaria.sql
└── README.md
```

## 🚀 Como Rodar o Projeto

### Pré-requisitos

- XAMPP, WAMP, MAMP ou similar (Apache + PHP + MySQL)
- Ou PHP 7.4+ com MySQL/MariaDB instalado
- Navegador web moderno

### Instalação

#### 1. Configurar o Banco de Dados

1. Abra o phpMyAdmin (geralmente em `http://localhost/phpmyadmin`)
2. Crie um banco de dados chamado `imobiliaria_db`
3. Importe o arquivo `database/imobiliaria.sql`

```sql
-- Via linha de comando:
mysql -u root -p imobiliaria_db < database/imobiliaria.sql
```

#### 2. Configurar a Conexão

Edite o arquivo `config/db.php` se necessário:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'imobiliaria_db');
define('DB_USER', 'root');      // seu usuário do MySQL
define('DB_PASS', '');          // sua senha do MySQL
```

#### 3. Iniciar o Servidor

**Opção A - XAMPP:**
1. Copie o projeto para `htdocs`:
   ```
   c:/xampp/htdocs/imobiliaria/
   ```
2. Inicie o Apache e MySQL no XAMPP Control Panel
3. Acesse: `http://localhost/imobiliaria/public/`

**Opção B - PHP Built-in Server:**
```bash
cd "c:/xampp/htdocs/TCC TENTATIVA"
php -S localhost:8000 -t public
```
Acesse: `http://localhost:8000/`

#### 4. Permissões (Linux/Mac)
```bash
chmod 755 -R public/uploads/
```

## 🔑 Credenciais de Acesso

### Administrador
- **E-mail:** admin@imobiliaria.com
- **Senha:** admin123

### Usuário Comum (exemplo)
Você pode cadastrar novos usuários pelo formulário de cadastro no site.

## 📱 Páginas do Site

| Página | URL | Descrição |
|--------|-----|-----------|
| Início | `/public/index.php` | Página inicial com destaque |
| Imóveis | `/public/imoveis.php` | Listagem com filtros |
| Detalhes | `/public/detalhes.php?id=X` | Detalhes do imóvel |
| Contato | `/public/contato.php` | Formulário de contato |
| Login | `/public/login.php` | Login de usuários |
| Cadastro | `/public/cadastro.php` | Cadastro de usuários |

## 📊 Painel Administrativo

| Página | URL | Descrição |
|--------|-----|-----------|
| Dashboard | `/admin/dashboard.php` | Visão geral |
| Imóveis | `/admin/imoveis.php` | Gerenciar imóveis |
| Usuários | `/admin/usuarios.php` | Gerenciar usuários |
| Mensagens | `/admin/contatos.php` | Ver mensagens |

## 🎯 Features Adicionais

- **Responsividade:** Funciona em desktop, tablet e mobile
- **Filtros avançados:** Por tipo, preço, quartos, cidade
- **Imagens:** Upload de fotos dos imóveis
- **Destaques:** Marcar imóveis em destaque
- **Status:** Controlar disponibilidade dos imóveis

## 📝 Para seu TCC

### Sugestões de Funcionalidades Extras

1. **Upload de múltiplas imagens** por imóvel
2. **Galeria de fotos** na página de detalhes
3. **Busca por mapa** com localização
4. **Favoritos** para usuários logados
5. **Histórico devisualizações**
6. **Relatórios** em PDF
7. **Envio de e-mail** automático
8. **Integração com WhatsApp**
9. **Calculadora de financiamento**
10. **Comparação de imóveis**

### Slides para Apresentação

1. **Capa** - Título, logo, nomes
2. **Introdução** - Contextualização do problema
3. **Objetivos** - Geral e específicos
4. **Justificativa** - Por que desenvolver?
5. **Tecnologias** - Ferramentas utilizadas
6. **Arquitetura** - Diagrama do sistema
7. **Banco de Dados** - DER ou modelo relacional
8. **Funcionalidades** - Demonstração
9. **Resultados** - O que foi alcançado
10. **Conclusão** - Considerações finais
11. **Referências**

## ⚠️ Problemas Comuns

### Erro de conexão com banco
- Verifique se MySQL está rodando
- Confirme as credenciais em `config/db.php`

### Imagens não carregam
- Verifique se a pasta `public/uploads/` existe
- Verifique permissões de escrita

### Página em branco
- Ative `display_errors` no PHP
- Verifique os logs do Apache

## 📧 Suporte

Para dúvidas sobre o projeto, consulte a documentação do código ou entre em contato.

## 📄 Licença

Este projeto é para fins educacionais (TCC).

---

**Desenvolvido para fins acadêmicos**
