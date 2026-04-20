<?php

namespace App\Jobs;

use App\Services\AIService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class GenerateProductAIJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $payload;
    public string $jobId;

    /**
     * Create a new job instance.
     *
     * @param array $payload
     * @param string $jobId
     */
    public function __construct(array $payload, string $jobId)
    {
        $this->payload = $payload;
        $this->jobId = $jobId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $cacheKey = 'ai:job:' . $this->jobId;

        // Mark processing
        Cache::put($cacheKey, [
            'status' => 'processing',
            'updated_at' => now()->toDateTimeString(),
        ], 60 * 60);

        try {
            $service = new AIService();
            $imageAnalysis = $service->analyzeImageContext([
                'name' => $this->payload['name'] ?? '',
                'category' => $this->payload['category'] ?? '',
                'image_url' => $this->payload['image_url'] ?? '',
            ]);

            $this->payload['image_analysis'] = $imageAnalysis['summary'] ?? '';
            $result = $service->generateProductAI($this->payload);

            if (! empty($result['error'])) {
                Cache::put($cacheKey, [
                    'status' => 'failed',
                    'error' => $result['error'],
                    'raw' => $result['raw'] ?? null,
                    'updated_at' => now()->toDateTimeString(),
                ], 60 * 60);

                return;
            }

            // Success: store result
            Cache::put($cacheKey, [
                'status' => 'completed',
                'result' => $result,
                'updated_at' => now()->toDateTimeString(),
            ], 60 * 60);

        } catch (Exception $e) {
            Cache::put($cacheKey, [
                'status' => 'failed',
                'error' => $e->getMessage(),
                'updated_at' => now()->toDateTimeString(),
            ], 60 * 60);
        }
    }
}
