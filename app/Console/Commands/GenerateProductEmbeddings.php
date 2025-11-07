<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Services\EmbeddingService;

class GenerateProductEmbeddings extends Command
{
    protected $signature = 'embeddings:generate {--force}';
    protected $description = 'Generate product embeddings for all products';

    protected EmbeddingService $embeddingService;

    public function __construct(EmbeddingService  $embeddingService)
    {
        parent::__construct();
        $this->embeddingService = $embeddingService;
    }

    public function handle()
    {
        $products = Product::query()
            ->when(!$this->option('force'), function ($q) {
                $q->whereNull('embedding');
            })
            ->get();

        if ($products->isEmpty()) {
            $this->info('No products to process.');
            return 0;
        }

        $bar = $this->output->createProgressBar($products->count());
        $bar->start();

        foreach ($products as $product) {
            // Choose representative text for embedding: title + short description
            $text = $product->title . ' - ' . ($product->short_des ?? ($product->short_description ?? ''));

            try {
                $embedding = $this->embeddingService->getEmbedding($text);
                $product->embedding = $embedding;
                $product->save();
            } catch (\Throwable $e) {
                // log and continue
                \Log::error('Embedding error for product ' . $product->id . ': ' . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->info("\nDone.");
        return 0;
    }
}