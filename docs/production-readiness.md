Production readiness checklist

1) Environment

- Set OpenAI keys in `.env`: `OPENAI_API_KEY`, optionally `OPENAI_API_BASE`, `OPENAI_MODEL`.
- Use Redis for cache/queue in production: set `CACHE_DRIVER=redis` and `QUEUE_CONNECTION=redis` in `.env`.

2) Start workers

Run a queue worker to process AI jobs and other background tasks:

```bash
php artisan config:clear
php artisan cache:clear
php artisan queue:work redis --sleep=1 --tries=3
```

In production run this under a process monitor (systemd, supervisor, etc.).

3) Rate-limiting & security

- AI endpoints now have throttle middleware; consider stricter limits or per-user quotas.
- Add server-side logging for AI usage to track cost and volume.

4) Frontend

- Admin layout has a global loader and toast helpers. Use `apiFetch(url, opts)` for AJAX calls.
- Product add/edit forms in modals are intercepted and submitted via `apiFetch`.

5) Testing

- A basic unit test added (`tests/Unit/ProductModelTest.php`). Run tests with `vendor/bin/phpunit`.

6) Next steps

- Replace polling with WebSocket pushes for job updates using `laravel-echo` + `laravel-websockets`.
- Harden AI request handling (sanitization, moderation, rate caps).
- Add comprehensive unit & feature tests covering controllers and job flows.
