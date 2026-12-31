# CargoTech — Sistema de Gerenciamento Logístico

Sistema web de gerenciamento logístico em **PHP puro + MySQL**, desenvolvido
como projeto próprio de estudo e portfólio. Nasceu como um CRUD acadêmico e,
depois, passou por uma revisão completa de segurança e qualidade em 11 etapas
— cada uma com commit próprio, contando a evolução no histórico do Git.

**Aplicação online:** https://cargotech.is-great.org/

## O que o sistema faz

- CRUD completo de **clientes** (com endereço), **encomendas**, **entregadores**,
  **veículos** e **roteiros** — a encomenda se liga ao cliente e ao roteiro, e o
  roteiro liga entregador + veículo
- Cadastro e login de usuários com senha em hash, sessão protegida e logout
- Validação no servidor (CEP, UF, CPF, placa, peso/valor, e-mail, senha mínima)
  com mensagens honestas de sucesso e erro
- Exclusão com regra clara: registro com vínculo (ex.: cliente com encomendas)
  não é excluído em silêncio — o sistema avisa o motivo
- Interface responsiva com Bootstrap e layout compartilhado via includes

## Tecnologias

- PHP (mysqli, sem framework)
- MySQL (InnoDB, charset `utf8mb4`)
- HTML5, CSS3, JavaScript e Bootstrap

## Segurança e qualidade — as 11 etapas

| # | Etapa |
|---|-------|
| 1 | **Prepared statements** em todos os DAOs (contra SQL injection) |
| 2 | **Autenticação** em todas as telas internas, cookie de sessão `httponly`/`SameSite`, logout e regeneração do ID de sessão no login |
| 3 | **Escape de saída** com `htmlspecialchars` via helper `e()` (contra XSS) |
| 4 | **Token CSRF** em todos os formulários POST; exclusão só via POST, nunca por link GET |
| 5 | **Credenciais fora do código** (variáveis de ambiente ou `config.php` local ignorado pelo Git), charset `utf8mb4` e erro de conexão genérico |
| 6 | **Validação no servidor** + flash messages de sucesso/erro conferidas antes de declarar sucesso |
| 7 | Campo **valor declarado** da encomenda e tipos do banco ampliados (peso, valor, situação) |
| 8 | **Exclusão com verificação de vínculo** e transação no cadastro de cliente (endereço + cliente atômicos) |
| 9 | **Layout compartilhado** (`includes/head.php`, `navbar.php`, `footer.php`) e CSS duplicado removido |
| 10 | Ajustes de UX e limpeza: contato funcional, edição completa de cliente, IDs/`alt` e remoção de JS morto |
| 11 | Este README |

## Como rodar localmente

Pré-requisitos: PHP e MySQL (ex.: XAMPP).

1. Crie o banco e importe a estrutura:
   ```sql
   CREATE DATABASE entregas CHARACTER SET utf8mb4;
   ```
   Depois importe `entregas.sql` nesse banco. Se o seu banco já existia de
   uma versão anterior, rode uma vez o `atualizacao-etapa7-encomenda.sql`.
2. Configure a conexão — escolha uma das opções:
   - **Variáveis de ambiente:** `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
     (e, opcionalmente, `CONTACT_EMAIL` para o formulário de contato); ou
   - **Arquivo local:** copie `config.example.php` para `config.php` e
     preencha host, usuário, senha e banco. O `config.php` está no
     `.gitignore` — credencial real nunca vai para o repositório.
3. Sirva a pasta do projeto (ex.: `htdocs` do XAMPP) e acesse `index.php`
   pelo navegador. Cadastre um usuário e faça login para entrar nas telas
   internas.

> Sem configuração completa, o sistema para com uma mensagem genérica de
> erro — o detalhe fica apenas no log do servidor, sem vazar informação
> para o visitante.

## Estrutura do projeto

- `DAO/` — acesso a dados (um DAO por entidade + trait de prepared statements)
- `includes/` — autenticação, helpers (escape, CSRF, flash) e layout compartilhado
- `telas/` — telas por entidade (`cliente`, `encomenda`, `entregador`,
  `veiculo`, `roteiro`, `usuario`, `institucional`)
- `css/`, `img/` — estilos e imagens
- `entregas.sql` — estrutura do banco de dados
- `config.example.php` — modelo de configuração local
- `index.php` — login e ponto de entrada

## Limitações honestas

- Projeto de estudo/portfólio, não um sistema em produção: não há testes
  automatizados nem CI, e as etapas de segurança foram validadas de forma
  estática (leitura e checagem de código), sem uma suíte de testes rodando
  contra PHP/MySQL reais.
- O schema ainda aceita `NULL` em vários campos e não tem `UNIQUE` em
  placa/CPF/CNPJ — duplicidade é barrada na validação da aplicação, não no banco.
- A demo online depende da configuração do servidor (`config.php` ou
  variáveis de ambiente); sem ela, exibe o erro genérico descrito acima.

## Autor

Silvio Calixto da Silva — desenvolvedor em transição para TI, concluindo
Análise e Desenvolvimento de Sistemas na FATEC, com background em gestão de
operações e equipes.

- LinkedIn: https://www.linkedin.com/in/silviocalixto/
- Portfólio: https://novadev.site.je/
