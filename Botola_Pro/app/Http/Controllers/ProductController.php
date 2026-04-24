<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListProductsRequest;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService)
    {
    }

    public function index(ListProductsRequest $request): JsonResponse
    {
        return response()->json($this->productService->getProducts());
    }
}
