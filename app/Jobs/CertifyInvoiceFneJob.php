<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Services\FneService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CertifyInvoiceFneJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Nombre maximum de tentatives avant d'abandonner.
     */
    public int $tries = 5;

    /**
     * Délai d'attente (en secondes) entre chaque nouvelle tentative :
     * 1 min, 5 min, 15 min, 30 min.
     */
       
    public array $backoff = array(60, 300, 900, 1800);



    public function __construct(
        public Invoice $invoice
    ) {}

    public function handle(FneService $fneService): void
    {
        // Si la facture a déjà été certifiée manuellement entre-temps, on arrête
        if ($this->invoice->fresh()->isCertified()) {
            return;
        }

        $fneService->certifyInvoice($this->invoice);
    }

    /**
     * Exécuté si toutes les tentatives (5/5) ont échoué.
     */
    public function failed(Exception $exception): void
    {
        Log::critical("Échec définitif de la certification FNE après {$this->tries} tentatives", [
            'invoice_id'     => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
            'error'          => $exception->getMessage(),
        ]);
    }
}
