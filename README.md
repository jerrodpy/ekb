# Invoice Management System

Full-stack module for invoice management: create, view, edit invoices with amount validation and status workflow.

## Tech Stack

| Layer | Technologies |
|-------|-------------|
| Frontend | Nuxt 4, Vue 3.5, TailwindCSS 4, TypeScript, vee-validate + zod |
| Backend | PHP 8.3, Laravel 12 |
| DB / Cache | MySQL 8.0, Redis |
| Infrastructure | Docker Compose, Nginx |

## Quick Start

### Prerequisites

- Docker and Docker Compose
- Make
- Git

### 1. Clone and configure

```bash
git clone git@github.com:jerrodpy/ekb.git
cd ekb
cp backend/.env.example backend/.env
```

### 2. Build and start

```bash
make build
make up
```

### 3. Initialize backend

```bash
make ssh
```

Inside the PHP container:

```bash
composer install
php artisan key:generate
php artisan migrate
```

### 4. Access the app

| Service | URL |
|---------|-----|
| Frontend (Nuxt) | http://localhost:3000 |
| API | http://localhost:8077/api |

The frontend container automatically runs `npm install` and starts the Nuxt dev server.

## Docker Services

| Service | Port | Description |
|---------|------|-------------|
| nginx | 8077 | Reverse proxy to php-fpm |
| php-fpm | -- | Laravel application (PHP 8.3) |
| mysql | 3306 | MySQL 8.0 |
| redis | 6379 | Cache / sessions |
| node | 3000 | Nuxt dev server |

## API Endpoints

| Method | Path | Description |
|--------|------|-------------|
| GET | `/api/invoices` | Paginated list of invoices |
| GET | `/api/invoices/{id}` | Single invoice details |
| POST | `/api/invoices` | Create invoice |
| PUT | `/api/invoices/{id}` | Update invoice (only `pending`) |
| DELETE | `/api/invoices/{id}` | Delete invoice |
| PATCH | `/api/invoices/{id}/status` | Change status (`approved` / `rejected`, only from `pending`) |

## Development Commands

```bash
make build       # Build Docker images
make up          # Start containers
make down        # Stop containers
make restart     # Restart containers
make ssh         # PHP container shell
make logs        # Tail container logs

# Backend (inside PHP container)
make cs          # Code style check (PSR-12)
make cs-fix      # Auto-fix code style
make stan        # PHPStan static analysis

# Frontend
make lint        # ESLint check
make lint-fix    # ESLint auto-fix
```

---

## Screenshots

### Invoice List
![Invoice List](screenshot/invoices.png)

### Create Invoice
![Create Invoice](screenshot/invoices_create.png)

### Invoice Detail & Edit (Pending)
![Invoice Detail — Pending](screenshot/invoices_edit.png)

### Invoice Detail (Approved — editing disabled)
![Invoice Detail — Approved](screenshot/invoices_show.png)

---

## Architecture Decisions

### 1. How is frontend and backend structured?

**Backend** follows a layered Laravel architecture: `Controller -> Repository -> Model`. Form Requests handle validation (including business rules like "only pending invoices can be edited"). An `InvoiceStatus` enum enforces status values. Shared validation logic (gross = net + vat) is extracted into a `ValidatesInvoiceAmounts` trait to avoid duplication between Store and Update requests. The API returns a uniform JSON envelope `{data, message, success, errors_bag, code}`.

**Frontend** is a Nuxt 4 app with file-based routing. API communication is encapsulated in composables (`useApi`, `useInvoices`, `useInvoice`) with a typed `ApiError` class for consistent error handling. Forms use vee-validate + zod for client-side validation that mirrors backend rules. Formatting logic (dates, amounts) is centralized in `useFormatters` with cached `Intl` formatters. Reusable components (`StatusBadge`, `FormField`) keep templates DRY.

### 2. What trade-offs were made and why?

- **Repository pattern for a simple CRUD** -- adds a layer without much added logic, but keeps consistency with the existing codebase architecture and makes it easy to extend with filtering/search later.
- **SSR with `useAsyncData`** -- adds complexity over a pure SPA, but provides faster first paint and avoids client-side loading flash. The trade-off is managing server vs client API base URLs in Docker.
- **Status change as a separate PATCH endpoint** instead of being part of the general PUT -- cleaner semantics (status change is a business action, not field editing), simpler validation, and allows different permission rules in the future.
- **No authentication** -- as specified in the task requirements. In production, all endpoints would be guarded by middleware.

### 3. What would be improved in a production version?

- Authentication and authorization (role-based access control)
- Pagination controls on the frontend (page navigation, per-page selector)
- Audit log for status changes (who approved/rejected and when)
- Database indexes on `due_date` and `status` for filtering performance
- E2E tests (Playwright/Cypress) and backend feature tests (PHPUnit)
- API rate limiting
- Optimistic UI updates for better perceived performance
- i18n support for multi-language interface

### 4. What UX edge cases were considered?

- **Loading states** -- spinner shown while fetching data on both list and detail pages
- **Error states** -- API errors displayed with retry option; server validation errors shown per-field
- **Form locking** -- edit form is fully disabled when invoice status is not `pending`, with an explanation message
- **Double-click prevention** -- delete and status change actions have guards to prevent duplicate requests
- **Confirmation dialogs** -- destructive actions (delete, approve, reject) require user confirmation
- **Auto-calculation** -- `gross_amount` updates in real-time as `net_amount` or `vat_amount` change
- **Date validation** -- `due_date` input has `min` attribute set to `issue_date`, preventing invalid selection at the browser level before form validation runs
- **Network error handling** -- API wrapper normalizes all error types (validation, network, server) into a consistent `ApiError` format