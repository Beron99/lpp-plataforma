# LPP - Clube do Livro Kahwage

Sistema de gerenciamento de clube do livro com área de membros, ebooks, audiobooks e obras de arte.

## Stack Tecnológica

- **Backend**: Laravel 12
- **Frontend**: Tailwind CSS v4, Alpine.js
- **Database**: MySQL
- **Build Tool**: Vite

## Requisitos

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+

## Instalação Local

```bash
# Clonar repositório
git clone https://github.com/seu-usuario/lpp-laravel.git
cd lpp-laravel

# Instalar dependências PHP
composer install

# Instalar dependências Node
npm install

# Copiar arquivo de ambiente
cp .env.example .env

# Gerar chave da aplicação
php artisan key:generate

# Configurar banco de dados no .env
# DB_DATABASE=lpp
# DB_USERNAME=root
# DB_PASSWORD=

# Rodar migrações
php artisan migrate

# Popular dados de exemplo
php artisan db:seed

# Compilar assets
npm run build

# Iniciar servidor
php artisan serve
```

## Deploy no Railway

1. Conecte seu repositório GitHub ao Railway
2. Configure as variáveis de ambiente:
   - `APP_KEY` - Gere com `php artisan key:generate --show`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `DB_CONNECTION=mysql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (do serviço MySQL do Railway)
3. O Railway usará o `nixpacks.toml` para build automático

## Credenciais de Teste

### Admin
- URL: `/admin/login`
- Email: `admin@lpp.com`
- Senha: `password`

### Membro
- URL: `/login`
- Email: `membro@teste.com`
- Senha: `12345678`

## Estrutura do Projeto

```
app/
├── Http/Controllers/
│   ├── Admin/          # Controllers do painel admin
│   ├── Auth/           # Controllers de autenticação
│   ├── Member/         # Controllers da área do membro
│   └── Public/         # Controllers públicos (landing, checkout)
├── Models/             # Eloquent Models
├── Services/           # Services (MercadoPago, MelhorEnvio)
└── Http/Middleware/    # Middlewares customizados

resources/views/
├── admin/              # Views do painel admin
├── layouts/            # Layouts (admin, app, public)
├── member/             # Views da área do membro
└── public/             # Views públicas
```

## Funcionalidades

### Área Pública
- Landing Page com planos
- Checkout com cálculo de frete
- Login de membros

### Área do Membro
- Dashboard com conteúdos em progresso
- Biblioteca de Ebooks com player
- Biblioteca de Audiobooks com player
- Galeria de Obras de Arte
- Dicas e Curiosidades

### Painel Admin
- Dashboard com métricas
- CRUD de Ebooks
- CRUD de Audiobooks
- CRUD de Obras
- Gestão de Membros
- Gestão de Pedidos

## Licença

Proprietário - Todos os direitos reservados.
