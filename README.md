# Loja Virtual – Editora do Conhecimento

Projeto acadêmico (ADS – 2º semestre) de um site de vendas simples,
feito apenas com **HTML, CSS, PHP e MySQL**.

## Como rodar (XAMPP)

1. Instale o [XAMPP](https://www.apachefriends.org/) e inicie **Apache** e **MySQL**.
2. Copie a pasta `loja-editora` para `C:\xampp\htdocs\`.
3. Acesse `http://localhost/phpmyadmin`, clique em **Importar** e envie o arquivo `banco.sql`.
4. Abra `http://localhost/loja-editora` no navegador.

Se o seu MySQL tiver senha, altere em `config/conexao.php`.

## Acesso ao painel admin

- Endereço: `http://localhost/loja-editora/admin`
- Usuário: `admin`
- Senha: `admin123`

## Funcionalidades

**Loja (cliente)**
- Vitrine de livros com busca por título e filtro por categoria
- Página de detalhes do livro
- Carrinho de compras (guardado na sessão)
- Finalização do pedido com dados do cliente e baixa no estoque

**Painel admin**
- Login com senha criptografada (`password_hash` / `password_verify`)
- Cadastrar, editar e excluir produtos (com upload da capa)
- Cadastrar e excluir categorias
- Ver pedidos e alterar o status (Pendente, Pago, Enviado, Entregue, Cancelado)

## Estrutura

```
loja-editora/
├── banco.sql            → script do banco de dados
├── index.php            → vitrine
├── produto.php          → detalhes do livro
├── carrinho.php         → carrinho
├── finalizar.php        → checkout
├── config/conexao.php   → conexão e funções auxiliares
├── includes/            → cabeçalho e rodapé da loja
├── css/estilo.css       → estilos
├── uploads/             → imagens das capas
└── admin/               → painel administrativo
```

## Banco de dados

| Tabela          | Descrição                                   |
|-----------------|---------------------------------------------|
| administradores | Usuários do painel                          |
| categorias      | Categorias dos livros                       |
| produtos        | Livros à venda                              |
| pedidos         | Pedidos dos clientes                        |
| itens_pedido    | Livros de cada pedido (pedido × produto)    |

## Segurança aplicada

- Consultas com *prepared statements* (evita SQL Injection)
- `htmlspecialchars` na exibição (evita XSS)
- Senhas criptografadas
- Validação do tipo e tamanho das imagens enviadas
