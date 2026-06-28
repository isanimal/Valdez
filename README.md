# Valdez Cosmetics

Laravel e-commerce demo for a cosmetics store with login, products, blog, cart, checkout, admin management, and a separate seller asset manager service.

## Local Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Open the main app at `http://127.0.0.1:8000`.

## Demo Accounts

All demo accounts use password `password`.

- Admin: `admin@valdez.test`
- Seller: `seller@valdez.test`
- Customer: `customer@valdez.test`

## Seller Asset Manager

The seller asset manager runs as a separate Docker service and stores uploaded files in a Docker named volume, separate from Laravel storage.

```bash
docker compose up --build seller-assets-service
```

Open `http://localhost:8081`, or login as the seller and use `/seller/assets`.

## Full Docker Run

The compose file can also run the Laravel app service if dependencies already exist in the project directory:

```bash
composer install
npm install
npm run build
php artisan migrate:fresh --seed
docker compose up --build
```

- Main app: `http://localhost:8000`
- Seller asset manager: `http://localhost:8081`

## Verification

```bash
php artisan test
```

The main app validates product and blog uploads as images only. The seller asset manager is isolated in a separate container and does not share Laravel's database or storage.

## Security Testing

This project does not include a real command-execution path, webshell, or hidden backdoor. Use the checks below to verify upload handling and service isolation.

### Main App Upload Validation

Login as the admin account, then open:

```text
http://127.0.0.1:8000/admin/products
```

Create a new product and try uploading a non-image file in the image field. Expected result: Laravel rejects the upload with an image validation error.

Run the automated upload validation test:

```bash
php artisan test --filter=admin_product_upload
```

### Seller Asset Service Isolation

Start the seller asset manager:

```bash
docker compose up -d seller-assets-service
```

Open:

```text
http://localhost:8081
```

Upload store assets such as `.txt`, `.pdf`, `.jpg`, `.png`, or other attachment types. Files are stored in the Docker named volume `seller_uploads`, not in Laravel storage, and are returned as downloads instead of being executed.

Confirm the service user is not root:

```bash
docker compose exec seller-assets-service id
```

Confirm the uploaded files are in the Docker volume:

```bash
docker compose exec seller-assets-service find /app/storage/uploads -maxdepth 1 -type f -print
```

Confirm the container does not mount the project directory:

```bash
docker inspect valdez-seller-assets-service-1 --format '{{ json .Mounts }}'
```

### UI Copy Check

The user-facing UI should not contain security-training labels or exploit hints:

```bash
rg -n -i "\b(ctf|vulnerable|rce|webshell|flag|hint)\b" resources/views seller-assets-service/public
```

Expected result: no output.
