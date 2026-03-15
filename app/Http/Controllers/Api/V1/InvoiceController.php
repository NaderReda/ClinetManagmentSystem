<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Http\Requests\Api\V1\StoreInvoiceRequest;
use App\Http\Requests\Api\V1\PayInvoiceRequest;
use App\Http\Resources\Api\V1\InvoiceResource;
use App\Notifications\InvoicePaid;
use Illuminate\Http\JsonResponse;
use SebastianBergmann\CodeUnit\TraitUnit;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Get /api/v1/invoices
    public function index(): JsonResponse
    {
        $invoices = Invoice::with('patient')
        ->latest()->paginate(15);
        return InvoiceResource::collection($invoices)->response();
    }

    /**
     * Store a newly created resource in storage.
     */

    //Post /api/v1/invoices 
    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $invoice = Invoice::create($request->validated());
        return (new InvoiceResource($invoice->load('patient')))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */

    // Post /api/v1/invoices/{invoice}/pay
    public function pay(PayInvoiceRequest $request,Invoice $invoice): JsonResponse
    {
        if($invoice->status === 'paid'){
            return response()->json([
                'status' => false,
                'message' => 'Invoice already paid',
            ],422);
        }
        $invoice->update([
            'status' => 'paid',
            'payment_method' => $request->payment_method,
            'paid_at' => now(),
        ]);
        // اشعار للمريض
        $invoice->patient->notify(new InvoicePaid($invoice));
        return (new InvoiceResource($invoice))->response();
    }

    //  Get /api/v1/invoices/{invoice}
    public function show(Invoice $invoice): JsonResponse
    {
        return (new InvoiceResource($invoice->load(['patient','appiontment'])))->response();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    // Delete /api/v1/invoices/{invoice}
    public function destroy(Invoice $invoice): JsonResponse
    {
        if($invoice->status === 'paid'){
            return response()->json([
                'status' => false,
                'message' => 'Cannot delete a paid invoice',
            ], 409);
            $invoice->delete();
            return response()->json([
                'status' => true,
                'message' => 'Invoice deleted'
            ]);
        }
    }
}
