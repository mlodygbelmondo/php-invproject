<?php

namespace App\Http\Controllers\Invoice;

use App\Http\Controllers\Controller;
use App\Services\InvoicesService;
use Illuminate\Http\RedirectResponse;

class MarkPaidController extends Controller
{
    public function __construct(
        protected InvoicesService $service,
    ) {}

    public function __invoke($id): RedirectResponse
    {
        return $this->service->markPaid($id);
    }
}
