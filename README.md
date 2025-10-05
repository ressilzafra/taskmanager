Ressil Zafra — Laravel Task Manager (README)

A Laravel 12 + Vue 3 (Vite) app for managing projects, tasks, and per-project priorities.

REQUIREMENTS
- PHP 8.2 (with pdo_mysql, mbstring, fileinfo)
- Composer 2
- Node v21.7.2 / npm 10.5.0
- MySQL or MariaDB

1) GET THE CODE
- Download and extract the zip into your web development directory.
- Open a terminal in the project folder.

2) INSTALL DEPENDENCIES
- composer install
- npm install

3) ENVIRONMENT SETUP
- Copy .env.example to .env
- Update .env for your database connection:
  APP_NAME="Laravel"
  APP_ENV=local
  APP_URL=http://localhost
  APP_DEBUG=true

  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=your_db
  DB_USERNAME=your_user
  DB_PASSWORD='your_password'   (keep quotes if password has # or special chars)

- Generate the app key (if missing):
  php artisan key:generate

4) DATABASE
- Create the database in MySQL/MariaDB.
- Run migrations:
  php artisan migrate
- (Optional) Seed:
  php artisan db:seed

5) RUN THE APP

Option A: Dev mode (Vite + hot reload)
- Terminal A: php artisan serve   (http://127.0.0.1:8000)
- Terminal B: npm run dev

Option B: Build once (no dev server)
- npm run build
- php artisan serve

If the Vue UI doesn’t render, run: npm run build

TECH STACK
- Laravel 12
- Vue 3, Vite 7, laravel-vite-plugin
- Vuetify 3, Tailwind v4, Axios
- Drag & drop via vuedraggable
- DB schema: projects, tasks, project_task (pivot with priority)

COMMON ISSUES & FIXES
- “Could not find driver” (PDO MySQL):
  Enable extension=pdo_mysql in the php.ini shown by: php --ini
- DB won’t connect:
  Use DB_HOST=127.0.0.1; keep DB_PASSWORD quoted if it contains #.
- Vue not loading:
  Use npm run dev (for HMR) or npm run build (for production assets).
- Node mismatches:
  Use Node v21.7.2 / npm 10.5.0; if issues persist, delete node_modules and package-lock.json then run npm install.

URLS
- App: http://localhost:8000

EXTRAS
- A screenshot is included in the zip for reference.
- I can deploy a live demo on my server upon request.

SCRIPTS (reference)
- composer install
- php artisan key:generate
- php artisan migrate
- npm install
- npm run dev    (or: npm run build)
- php artisan serve

Enjoy!
