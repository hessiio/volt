# VOLT

A small audio and workspace-gear storefront. A **Laravel 13 JSON API** (`backend/`) plus a **Vue 3 + Tailwind CSS v4** single-page app (`frontend/`).

Browse and search products, sign up or log in, fill a bag, and check out.

## Stack

- **API:** PHP 8.3+, Laravel 13, Sanctum, PostgreSQL
- **Web:** Vue 3, TypeScript, Vite, Pinia, Vue Router, Tailwind CSS v4

## Requirements

PHP 8.3+, Composer, PostgreSQL, Node 22+, pnpm

## Setup

Create the databases (credentials match `backend/.env.example`):

```sql
CREATE USER volt WITH PASSWORD 'secret';
CREATE DATABASE volt OWNER volt;
CREATE DATABASE volt_testing OWNER volt;
```

Start the API:

```bash
cd backend
composer setup   # install, create .env, generate key, migrate, seed
composer dev     # http://localhost:8000
```

Start the web app:

```bash
cd frontend
pnpm install
cp .env.example .env
pnpm dev         # http://localhost:5173
```

Demo login: `demo@volt.test` / `password`

## API

All routes are under `/api`. Authenticated routes need `Authorization: Bearer <token>`.

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| GET | `/products` | | List products (`?category=`, `?q=`) |
| GET | `/products/{id}` | | Product detail |
| POST | `/register`, `/login` | | Returns a token |
| GET | `/user` | yes | Current user |
| POST | `/logout` | yes | Revoke token |
| GET, POST | `/cart` | yes | View cart, add item |
| PATCH, DELETE | `/cart/{id}` | yes | Change quantity, remove item |
| POST | `/checkout` | yes | Turn the cart into an order |

## Commands

```bash
cd backend  && composer test      # run API tests
cd frontend && pnpm typecheck     # type check
cd frontend && pnpm build         # production build to frontend/dist
```

## License

MIT
