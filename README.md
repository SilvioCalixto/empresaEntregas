# CargoTech — Sistema de Gerenciamento Logístico

Sistema web para gerenciamento logístico, desenvolvido como projeto próprio de estudo e portfólio.

**Aplicação online:** https://cargotech.is-great.org/

## O que o sistema faz

- CRUD completo de clientes, entregadores e roteiros
- Autenticação de usuários e proteção de sessões
- Formulários dinâmicos com validações
- Integração com banco de dados relacional MySQL
- Interface responsiva

## Tecnologias

- PHP
- MySQL
- JavaScript
- HTML5 e CSS3
- Bootstrap

## Como rodar localmente

1. Suba um servidor PHP com MySQL (ex.: XAMPP) e importe `entregas.sql`.
2. Copie `config.example.php` para `config.php` e preencha host, usuário,
   senha e banco. O `config.php` fica fora do Git; em produção, use as
   variáveis de ambiente `DB_HOST`, `DB_USER`, `DB_PASS` e `DB_NAME`.
3. Acesse `index.php` pelo navegador.

A conexão usa charset `utf8mb4` e, em caso de erro, mostra uma mensagem
genérica — o detalhe fica apenas no log do servidor.

## Estrutura do projeto

- `DAO/` — acesso a dados
- `css/` — estilos
- `js/` — scripts
- `img/` — imagens
- `telas/` — telas da aplicação
- `entregas.sql` — estrutura do banco de dados
- `index.php` — ponto de entrada

## Autor

Silvio Calixto da Silva — desenvolvedor em transição para TI, concluindo Análise e Desenvolvimento de Sistemas na FATEC.
LinkedIn: https://www.linkedin.com/in/silviocalixto/
Portfólio: https://novadev.site.je/
