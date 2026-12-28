<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class InvoiceController extends Controller
{
    public function show(Booking $booking, InvoiceService $invoiceService): BinaryFileResponse
    {
        $invoice = $this->getInvoiceForOwner($booking, $invoiceService);
        $path = Storage::disk('local')->path($invoice->pdf_path);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $invoice->invoice_number . '.pdf"',
        ]);
    }

    public function download(Booking $booking, InvoiceService $invoiceService): BinaryFileResponse
    {
        $invoice = $this->getInvoiceForOwner($booking, $invoiceService);

        return response()->download(
            Storage::disk('local')->path($invoice->pdf_path),
            $invoice->invoice_number . '.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }

    private function getInvoiceForOwner(Booking $booking, InvoiceService $invoiceService): Invoice
    {
        $customer = $booking->customer;
        $user = request()->user();
        $isOwner = $customer->user_id === $user->id
            || ($customer->user_id === null && strcasecmp($customer->email, $user->email) === 0);

        abort_unless($isOwner, 403);

        $invoice = $invoiceService->ensureForBooking($booking);
        abort_unless($invoice?->pdf_path && Storage::disk('local')->exists($invoice->pdf_path), 404);

        return $invoice;
    }
}
