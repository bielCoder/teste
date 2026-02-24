# 🚀 FormTest - Laravel + Docker

Projeto simples de formulário de contato desenvolvido com Laravel, utilizando Docker para ambiente isolado com:

- PHP 8.2 (FPM)
- Nginx
- MySQL 8
- TailwindCSS (CDN)

---

# 📌 Sobre o Projeto

Aplicação web com:

- Formulário de contato
- Validação de dados
- Persistência no banco de dados
- Listagem de contatos registrados
- Layout moderno com Tailwind (Dark Mode)
- Estrutura MVC organizada

Tudo rodando via Docker.

---

# 🐳 Requisitos

- Docker
- Docker Compose (v2+)
- Git (opcional)

---

# ⚙️ Instalação

## 1 Clonar o projeto


git clone <url-do-repositorio>
cd nome-do-projeto
## 2 Subir os containers
docker compose up -d --build

### 3 Instalar dependências do Laravel
docker exec -it laravel_app composer install

#### 4 Gerar chave da aplicação

docker exec -it laravel_app php artisan key:generate

##### 5 Rodar as migrations
docker exec -it laravel_app php artisan migrate

🔧 Configuração do Banco (.env)

Certifique-se que o .env esteja assim:

DB_CONNECTION=mysql
DB_HOST=laravel_mysql
DB_PORT=3306
DB_DATABASE=tests
DB_USERNAME=root
DB_PASSWORD=root

▶️ Como Rodar o Projeto

Após subir os containers:

Acesse:

http://localhost:8000

created by: Gabriel Henrique Carvalho de Sousa
