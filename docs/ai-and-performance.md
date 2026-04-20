AI & Performance Setup

Overview
- The admin panel now uses a queued AI generation flow (Laravel Job) and caches job status/results in the cache store (recommended: Redis).
- Frontend starts the job and polls a job-status endpoint; this keeps the UI snappy and the API usage off the main request thread.

Required .env changes
- Add your OpenAI (or compatible) API key and optional model/base:

OPENAI_API_KEY=your_api_key_here
OPENAI_MODEL=gpt-4o-mini
OPENAI_API_BASE=https://api.openai.com

- Configure cache/queue/broadcast drivers for Redis (recommended):

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
BROADCAST_DRIVER=redis

Install Redis support
- Use the PHP Redis extension or predis client. For Windows development you can use the phpredis extension.

Composer (optional Predis):
composer require predis/predis

Queue worker
- Start a worker that will process AI jobs and other queued jobs:

# development (foreground)
php artisan queue:work redis --sleep=1 --tries=3

# production: use a process manager (supervisord, systemd) to run the command

Broadcast / real-time (optional)
- If you want real-time push updates instead of polling, set up Laravel Echo + a broadcaster (Pusher or laravel-websockets).
- Example (laravel-websockets): https://github.com/beyondcode/laravel-websockets

How the AI flow works
1. Admin UI posts to `/admin/products/ai-generate` with product info.
2. Server enqueues `GenerateProductAIJob` and returns a `job_id`.
3. Frontend polls `/admin/products/ai-job-status/{job_id}` until status is `completed` or `failed`.
4. When completed, the cached AI result is returned and shown in the preview modal; admin can edit and apply.

Notes
- If `QUEUE_CONNECTION=sync`, queued jobs will run synchronously (convenient for dev without a worker).
- Cache TTL for job entries is set to 60 minutes; adjust as needed.
- Add rate-limiting (middleware) to the AI endpoint in production to avoid abuse or runaway costs.

Next recommended steps
- Add rate-limiting middleware to `admin.product.generate_ai` (throttle).
- Add server-side logging for AI usage and cost metrics.
- Optionally, implement real-time job updates via WebSockets to replace polling.

