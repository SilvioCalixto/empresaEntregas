# CargoTech — Sistema de Gerenciamento Logístico

Sistema web para gerenciamento logístico, desenvolvido como projeto próprio de estudo e portfólio em PHP puro e MySQL.

**Aplicação online:** https://cargotech.is-great.org/

## O que o sistema faz

- CRUD completo de clientes, encomendas, entregadores, veículos e roteiros
- Autenticação de usuários, com todas as telas internas protegidas e logout que destrói a sessão
- Formulários com validações e interface responsiva
- Acesso a dados com prepared statements (mysqli), sem montar SQL com entrada do usuário

## Tecnologias

- PHP (sem framework)
- MySQL
- JavaScript
- HTML5 e CSS3
- Bootstrap

## Como rodar localmente

Pré-requisitos: PHP 8+, MySQL e um servidor local como XAMPP, WAMP ou o servidor embutido do PHP.

1. Clone o repositório e coloque a pasta dentro do diretório do servidor (ex.: `htdocs` do XAMPP) ou aponte o servidor para ela.
2. Crie um banco MySQL e importe o arquivo `entregas.sql` da raiz do projeto — ele cria as tabelas, incluindo a de usuários.
3. Ajuste as credenciais de conexão no DAO de conexão, em `DAO/`, para o seu MySQL local.
4. Suba o Apache/PHP e o MySQL, abra `index.php` no navegador e faça login com um usuário cadastrado na tabela de usuários.

## Estrutura do projeto

- `DAO/` — acesso a dados, com prepared statements
- `includes/` — autenticação e trechos compartilhados
- `telas/` — telas da aplicação (cadastros, edições, listagens e institucional)
- `css/`, `js/`, `img/` — estilos, scripts e imagens
- `entregas.sql` — estrutura do banco de dados
- `index.php` — login e ponto de entrada

## Estado do projeto

Projeto de portfólio em evolução. As etapas recentes foram de segurança: prepared statements em todos os DAOs, autenticação em todas as telas internas, regeneração de ID de sessão no login e cookies de sessão protegidos. A validação dessas etapas foi estática, sobre o código; testes automatizados ainda não fazem parte do projeto.

## Autor

Silvio Calixto da Silva — desenvolvedor em transição para TI, na reta final de Análise e Desenvolvimento de Sistemas na FATEC.
LinkedIn: https://www.linkedin.com/in/silviocalixto/
Portfólio: https://novadev.site.je/
