# CRUD_BACKEND — Sistema de Gerenciamento de Produtos

**Equipe:** __EQUIPE__ (preencher com número e nome da equipe)

Aplicação web CRUD para cadastro, listagem, edição, exclusão e pesquisa de produtos,
desenvolvida com **HTML, CSS, JavaScript, PHP e MariaDB**.

## 🧰 Tecnologias

- HTML5 / CSS3
- JavaScript (validação e confirmação de exclusão)
- PHP 8+ (PDO)
- MariaDB / MySQL (via XAMPP)

## 📁 Estrutura

```
CRUD_BACKEND/
├── conexao.php       # Conexão PDO com o banco
├── index.php         # Listagem + pesquisa
├── cadastrar.php     # Formulário de cadastro
├── editar.php        # Formulário de edição
├── excluir.php       # Exclusão com confirmação
├── script.js         # Validações no client
├── style.css         # Estilos
├── script.sql        # Script de criação do banco e tabela
└── README.md
```

## 🚀 Como rodar (XAMPP)

1. Instale o **XAMPP** e inicie **Apache** e **MySQL** no painel de controle.
2. Copie a pasta `CRUD_BACKEND` para dentro de `C:\xampp\htdocs\`.
3. Abra o navegador em <http://localhost/phpmyadmin>.
4. Clique em **Importar** e selecione o arquivo `script.sql`
   (ou cole o conteúdo na aba **SQL** e execute). Isso cria o banco
   `loja_produtos` e a tabela `produtos` com alguns dados de exemplo.
5. Acesse o sistema em <http://localhost/CRUD_BACKEND/index.php>.

> Se seu MySQL usa senha para o usuário `root`, ajuste a variável `$pass`
> em `conexao.php`.

## ✅ Funcionalidades

- [x] Cadastrar produto (nome, descrição, categoria, quantidade, preço, data)
- [x] Listar produtos em tabela (ID, Nome, Categoria, Qtd, Preço, Data, Ações)
- [x] Editar produto carregando os dados atuais
- [x] Excluir produto com `confirm()` em JavaScript
- [x] Pesquisar produtos por **nome** ou **categoria**

## 🗄️ Banco de dados

- Nome do banco: **`loja_produtos`**
- Tabela principal: **`produtos`**

Schema completo em [`script.sql`](./script.sql).

## 📤 Como subir no GitHub

```bash
cd CRUD_BACKEND
git init
git add .
git commit -m "CRUD de produtos - PHP + MariaDB"
git branch -M main
git remote add origin https://github.com/<seu-usuario>/CRUD_BACKEND.git
git push -u origin main
```
