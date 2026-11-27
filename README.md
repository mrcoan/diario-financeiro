# 💰 Diário Financeiro

Sistema web de controle financeiro pessoal, desenvolvido como projeto acadêmico para praticar desenvolvimento back-end com PHP, MySQL e integração com tecnologias front-end.

A aplicação permite cadastrar entradas, saídas e investimentos, acompanhar o resumo financeiro mensal e consultar o histórico de movimentações por meio de filtros de período e tipo de transação.

## 📚 Sobre o Projeto

### 👤 Integrante

- **Nome:** Marco Antonio Araujo de Almeida
- **Desenvolvimento:** Individual.

### 🎯 Situação-problema

A falta de organização e acompanhamento das finanças pessoais pode dificultar o controle de receitas, despesas e investimentos, comprometendo o planejamento financeiro.

Muitas pessoas não possuem uma ferramenta centralizada para registrar suas movimentações financeiras e acompanhar sua situação ao longo do tempo.

Diante desse cenário, foi proposta a criação de uma aplicação web que facilite o registro, a organização e o acompanhamento das finanças pessoais.

### 💡 Descrição do MVP

O Produto Mínimo Viável (MVP) consiste em uma aplicação web que permite ao usuário gerenciar suas movimentações financeiras de maneira simples e organizada.

Por meio de uma conta individual, o usuário pode:

- Cadastrar e autenticar-se no sistema.
- Registrar entradas, saídas e investimentos.
- Classificar movimentações por categorias.
- Consultar um resumo financeiro mensal.
- Visualizar o histórico de transações.
- Filtrar movimentações por período e tipo.
- Editar e excluir lançamentos.
- Atualizar seus dados cadastrais.

O objetivo principal do MVP é oferecer uma solução funcional para o controle financeiro pessoal, utilizando tecnologias web e banco de dados relacional.

## ✨ Funcionalidades

### Autenticação e conta

- Cadastro de usuários.
- Login e encerramento de sessão.
- Armazenamento seguro de senhas utilizando hash.
- Atualização do nome e da senha.
- Exclusão de conta mediante confirmação da senha.
- Opção para mostrar ou ocultar senhas nos formulários.

### Controle financeiro

- Cadastro de entradas, saídas e investimentos.
- Classificação de transações por categorias.
- Painel com resumo financeiro mensal.
- Visualização das movimentações recentes.
- Extrato completo de transações.
- Filtros por período e tipo de movimentação.
- Edição e exclusão de transações.
- Exportação do extrato em formato JSON.

## 🛠️ Tecnologias utilizadas

**Back-end**

- PHP (sem frameworks).
- MySQL.
- PDO para conexão e consultas ao banco de dados.

**Front-end**

- HTML5.
- CSS3.
- JavaScript.

**Bibliotecas e recursos externos**

- [Swiper.js](https://swiperjs.com/) — criação de carrossel de conteúdo.
- [AOS](https://michalsnik.github.io/aos/) — animações durante a rolagem da página.
- [Font Awesome](https://fontawesome.com/) — biblioteca de ícones.
- [Google Fonts](https://fonts.google.com/) — fontes utilizadas na interface.

## 🚀 Como executar localmente

### 1. Requisitos

- Servidor local com suporte a PHP e MySQL, como XAMPP, Laragon ou WAMP.
- PHP com a extensão PDO MySQL habilitada.
- Navegador atualizado.

### 2. Clonar o repositório

Clone o projeto e coloque a pasta no diretório do servidor local.

No XAMPP, por exemplo, utilize a pasta `htdocs`.

```bash
git clone URL_DO_REPOSITORIO
```

### 3. Criar o banco de dados

Abra o phpMyAdmin ou outro gerenciador MySQL e importe o arquivo:

`database/schema.sql`

O script cria automaticamente o banco de dados `diario_de_financas`, suas três tabelas e as categorias iniciais.

### 4. Configurar a conexão

Abra o arquivo `config/conexao.php` e ajuste as credenciais de acordo com seu ambiente:

```php
$host = 'localhost';
$user = 'root';
$db = 'diario_de_financas';
$pass = '';
```

Altere os valores conforme a configuração do seu servidor MySQL.

### 5. Acessar a aplicação

Com o Apache e o MySQL em execução, acesse pelo navegador:

```text
http://localhost/diario-financeiro/
```

Substitua `diario-financeiro` pelo nome da pasta utilizada no seu ambiente.

Após acessar a página inicial, crie uma conta pela tela de cadastro para começar a utilizar o sistema.

## 🗄️ Estrutura do banco de dados

O banco de dados possui três tabelas principais:

- **usuarios:** armazena os dados dos usuários, como nome, e-mail e senha com hash.
- **categorias:** armazena as categorias utilizadas na classificação das movimentações.
- **transacoes:** armazena os lançamentos financeiros, incluindo descrição, valor, tipo, data e vínculo com o usuário e, opcionalmente, uma categoria.

As transações possuem relacionamento com a tabela de usuários, utilizando `ON DELETE CASCADE`, para que sejam removidas quando a respectiva conta for excluída.

O relacionamento com categorias utiliza `ON DELETE SET NULL`, preservando a transação caso uma categoria seja removida.

As categorias são cadastradas inicialmente pelo script SQL e compartilhadas entre os usuários.

Para consultar a estrutura completa, acesse [`database/schema.sql`](./database/schema.sql).

## 🔒 Segurança

O projeto utiliza alguns mecanismos de segurança no tratamento dos dados e na autenticação:

- `password_hash()` e `password_verify()` para armazenamento e verificação de senhas.
- Consultas preparadas com PDO, reduzindo riscos de SQL Injection.
- Controle de sessão para restringir o acesso às páginas protegidas.
- Regeneração do ID da sessão após o login.
- Verificação de propriedade das transações, impedindo que um usuário acesse ou altere movimentações de outra conta.
- Confirmação da senha antes da exclusão da conta.

**Observação:** o projeto ainda possui melhorias de segurança planejadas, como proteção CSRF e limitação de tentativas de login.

## 📁 Organização do projeto

```text
diario-financeiro/
│
├── app/
│   ├── config.php
│   ├── extrato.php
│   ├── graficos.php
│   └── painel.php
│
├── config/
│   ├── conexao.php
│   └── .htaccess
│
├── css/
│   └── style.css
│
├── database/
│   └── schema.sql
│
├── img/
│   ├── logo.png
│   ├── logo-preta.png
│   ├── logo-branca.png
│   └── imagens de apresentação
│
├── includes/
│   ├── auth.php
│   ├── categorias.php
│   ├── mensagens.php
│   ├── transacoes.php
│   └── usuarios.php
│
├── js/
│   └── script.js
│
├── process/
│   ├── editar_transacao.php
│   ├── excluir_conta.php
│   ├── excluir_transacao.php
│   ├── logout.php
│   └── processar_lancamento.php
│
├── templates/
│   ├── bibliotecas_js.php
│   ├── footer.php
│   ├── head.php
│   ├── header_logado.php
│   ├── header_publico.php
│   └── toast.php
│
├── cadastro.php
├── index.php
├── login.php
├── recuperar_senha.php
└── README.md
```

## 🧭 Melhorias futuras

- [ ] Implementar recuperação de senha.
- [ ] Desenvolver gráficos de evolução financeira.
- [ ] Implementar proteção CSRF nos formulários.
- [ ] Exigir a senha atual para confirmar a alteração de senha.
- [ ] Implementar limite de tentativas de login.
- [ ] Aprimorar validações no back-end.
- [ ] Melhorar a acessibilidade e a experiência de uso.

## 📌 Status

Projeto em desenvolvimento contínuo, com foco no aprendizado de PHP, banco de dados, organização de código e desenvolvimento de aplicações web.
