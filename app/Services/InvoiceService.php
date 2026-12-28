<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\SiteContent;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

class InvoiceService
{
    public function ensureForBooking(Booking $booking): ?Invoice
    {
        if (! $booking->exists) {
            throw new InvalidArgumentException('Cannot issue an invoice for an unsaved booking.');
        }

        $booking = Booking::with(['customer', 'room', 'details.package', 'payment'])
            ->findOrFail($booking->getKey());

        if (! $booking->payment?->isPaid()) {
            return null;
        }

        $issuedAt = $booking->payment->paid_at ?? now();

        $invoice = Invoice::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'payment_id' => $booking->payment->id,
                'invoice_number' => sprintf('INV-%s-%06d', $issuedAt->format('Ymd'), $booking->id),
                'issued_at' => $issuedAt,
            ],
        );

        if ($invoice->payment_id !== $booking->payment->id) {
            throw new RuntimeException('Invoice payment does not match the booking payment.');
        }

        $disk = Storage::disk('local');
        $path = 'invoices/' . $invoice->invoice_number . '.pdf';

        if ($invoice->pdf_path !== $path || ! $disk->exists($path)) {
            $pdf = Pdf::loadView('pdf.invoice', [
                'invoice' => $invoice,
                'booking' => $booking,
                'payment' => $booking->payment,
                'issuerContact' => SiteContent::where('section', 'kontak')->first()?->data ?? [],
            ])->setPaper('a4');

            if (! $disk->put($path, $pdf->output())) {
                throw new RuntimeException('Invoice PDF could not be saved to private storage.');
            }

            $invoice->update(['pdf_path' => $path]);
        }

        return $invoice->refresh();
    }
}
