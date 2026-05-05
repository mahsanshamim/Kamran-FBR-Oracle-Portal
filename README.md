# FBR Invoice Portal

Laravel application configured to use an Oracle database via OCI8.

## Requirements
- PHP 8.2+
- Composer
- Oracle Instant Client installed on the machine
- PHP OCI8 extension enabled (required for runtime Oracle connectivity)

## Setup
```powershell
Set-Location "d:\\vs project\\FBR Invoice Portal"
composer install
```

Create or update `.env` values for Oracle:
- `DB_CONNECTION=oracle`
- `DB_HOST=127.0.0.1`
- `DB_PORT=1521`
- `DB_DATABASE=...`
- `DB_SERVICE_NAME=...`
- `DB_USERNAME=...`
- `DB_PASSWORD=...`
- `DB_TNS=` (optional; use if you prefer a full TNS descriptor)

## Run
```powershell
Set-Location "d:\\vs project\\FBR Invoice Portal"
php artisan serve
```

## Oracle Connection Check
A simple health endpoint is available:
- `GET /oracle/ping`

It returns a JSON payload with `ok`, `message`, and `error` keys.

## Tests
```powershell
Set-Location "d:\\vs project\\FBR Invoice Portal"
php artisan test
```
