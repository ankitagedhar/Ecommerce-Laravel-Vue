<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\SimilarityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductRecommendationController extends Controller
{
    protected SimilarityService $similarity;

    public function __construct(SimilarityService $similarity)
    {
        $this->similarity = $similarity;
    }

    /**
     * Return top N recommended products for given product id.
     *
     * GET /api/products/{id}/recommendations?limit=5
     */
    public function recommendations(Request $request, $id): JsonResponse
    {
        $limit = (int) $request->get('limit', 5);

        $product = Product::findOrFail($id);

        $baseEmbedding = $product->embedding;

        if (empty($baseEmbedding) || !is_array($baseEmbedding)) {
            return response()->json([
                'data' => [],
                'message' => 'No embedding available for base product'
            ]);
        }

        // fetch candidate products that have embeddings and exclude the same product
        $candidates = Product::whereNotNull('embedding')
            ->where('id', '!=', $product->id)
            ->get(['id', 'title', 'image', 'price', 'embedding']);

        $scores = [];

        foreach ($candidates as $candidate) {
            $score = $this->similarity->cosineSimilarity($baseEmbedding, $candidate->embedding ?? []);
            $scores[] = [
                'product' => $candidate,
                'score' => $score,
            ];
        }

        // sort by score desc, pick top N
        usort($scores, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $top = array_slice($scores, 0, $limit);

        $result = array_map(function ($item) {
            /** @var \App\Models\Product $p */
            $p = $item['product'];
            return [
                'id' => $p->id,
                'title' => $p->title,
                'image' => $p->image,
                'price' => $p->price,
                'score' => $item['score'],
            ];
        }, $top);

        return response()->json(['data' => $result]);
    }
}
