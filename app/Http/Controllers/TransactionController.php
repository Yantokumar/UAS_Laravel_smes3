<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function cetakPdf(string $id)
    {
        $transaction = Transaction::with('items')->findOrFail($id);

        $pdf = Pdf::loadView('transaction.cetak', [
            'transaction' => $transaction,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('bukti-transaksi-' . $transaction->transaction_code . '.pdf');
    }
}
