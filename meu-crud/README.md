README - Sistema de Gerenciamento de Produtos
💻 Sobre

Este é um sistema de gerenciamento de produtos desenvolvido em Laravel com interface responsiva usando Tailwind CSS.
Permite criar, editar, visualizar e excluir produtos, além de gerenciamento de perfil e autenticação de usuários.

🔑 Login de Teste

Para acessar o sistema, use o usuário de teste abaixo:

Email: tester@gmail.com

Senha: 12345678

O CRUD de produtos só está disponível para usuários autenticados.

🚀 Como Acessar

Clone o projeto:

git clone <seu-repositorio>
cd <nome-do-projeto>


Instale as dependências:

composer install
npm install
npm run dev


Configure o ambiente:

cp .env.example .env
php artisan key:generate


Ajuste as configurações de banco de dados no .env.

Execute as migrations:

php artisan migrate


Inicie o servidor:

php artisan serve


O sistema estará disponível em: http://127.0.0.1:8000

📝 Funcionalidades
1. Dashboard

Página inicial após login com resumo do sistema.

2. Produtos (CRUD)

Listar produtos: Página principal com tabela e estado "vazio" tratado.

Criar produto: Formulário com campos: Nome, Descrição, Preço, Data de Validade e Status.

Editar produto: Alterar informações existentes.

Visualizar produto: Página detalhada com informações do produto.

Excluir produto: Remove o produto com confirmação.

3. Perfil

Atualizar nome e email.

Alterar senha.

Configurações de aparência (tema claro/escuro).

Deletar conta.

⚡ Observações

Todas as rotas do CRUD são protegidas por autenticação.

Validação de formulário é feita no servidor.

Mensagens de sucesso ou erro aparecem após criar, editar ou deletar pr