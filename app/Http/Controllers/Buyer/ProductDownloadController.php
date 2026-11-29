<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductFile;
use App\Services\ProductDownloadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductDownloadController extends Controller
{
    public function __construct(private readonly ProductDownloadService $downloadService) {}

    public function download(Request $request, Product $product, ProductFile $file): StreamedResponse
    {
        abort_if($file->product_id !== $product->id, 404);
        abort_unless($this->downloadService->canDownloadFile($request->user(), $product, $file), 403);
        abort_unless(Storage::disk('local')->exists($file->file_path), 404);

        if ($request->user() !== null) {
            $this->downloadService->recordDownload($request->user(), $product, $file);
        }

        return Storage::disk('local')->download($file->file_path, $file->original_name);
    }
}
