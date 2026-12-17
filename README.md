# 🎮 Hyper Level

Catálogo de jogos em tema preto e vermelho, desenvolvido como projeto acadêmico full-stack. Permite organizar uma coleção de jogos com nota, status e gênero, tudo protegido por login.

## ✨ Funcionalidades

- **Autenticação:** cadastro e login de usuários, com senhas criptografadas e logout. Páginas protegidas só abrem para quem está autenticado.
- **CRUD completo de jogos:** cadastrar, listar, editar e excluir, com confirmação antes de excluir.
- **Busca e filtro:** pesquisa por título e filtro por gênero.
- **Validação de formulários:** no navegador (JavaScript/HTML) e no servidor (PHP).
- **Interface responsiva:** tema escuro feito com Bootstrap 5 e CSS próprio.

## 🛠️ Tecnologias

HTML5 · CSS3 · JavaScript · Bootstrap 5 · PHP · MySQL · phpMyAdmin · XAMPP

## 🗄️ Banco de dados

Banco `hyper_level`, com 3 tabelas:

| Tabela | Descrição |
|---|---|
| `generos` | Gêneros dos jogos (Ação, RPG, Aventura...) |
| `jogos` | Jogos cadastrados, ligados a um gênero (relacionamento 1xN por chave estrangeira) |
| `usuarios` | Usuários do sistema, com senha em hash |

## 🔒 Segurança

- Senhas guardadas com `password_hash` e conferidas com `password_verify`.
- Consultas preparadas (`prepare` e `bind_param`) contra SQL Injection.
- Proteção de páginas por sessão e saída de dados escapada com `htmlspecialchars`.

## 🚀 Como rodar

1. Instale o [XAMPP](https://www.apachefriends.org) e ligue o **Apache** e o **MySQL**.
2. Copie a pasta do projeto para `C:\xampp\htdocs\hyperlevel`.
3. Abra `http://localhost/phpmyadmin`, vá na aba **SQL**, cole o conteúdo de `banco.sql` e clique em **Executar**.
4. Acesse `http://localhost/hyperlevel/index.html` e crie sua conta.

## 📁 Estrutura

```
hyperlevel/
├── index.html          página inicial
├── login.php           entrar
├── cadastro.php        criar conta
├── logout.php          sair
├── jogos.php           listagem, busca e filtro
├── jogo_form.php       cadastrar e editar
├── jogo_excluir.php    excluir
├── banco.sql           criação do banco com dados de exemplo
├── includes/           conexão, autenticação, cabeçalho e rodapé
├── css/                estilo próprio
└── js/                 validações e modal
```

## 📚 Contexto

Projeto desenvolvido como atividade acadêmica para praticar integração entre front-end e back-end.
