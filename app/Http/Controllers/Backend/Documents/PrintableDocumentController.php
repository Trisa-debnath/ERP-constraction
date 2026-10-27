<?php

namespace App\Http\Controllers\Backend\Documents;

use App\Http\Controllers\Controller;
use App\Models\PrintableDocument;
use App\Modules\Documents\Services\PrintableDocumentService;
use Illuminate\Http\Request;

class PrintableDocumentController extends Controller
{
    public function __construct(private readonly PrintableDocumentService $printableDocumentService) {}

    public function download(Request $request, PrintableDocument $printableDocument)
    {
        $printableDocument = $this->printableDocumentService->accessibleDocument($request->user(), $printableDocument);

        return $this->printableDocumentService->download($printableDocument, $request->user(), $request);
    }
}
