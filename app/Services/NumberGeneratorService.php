<?php

namespace App\Services;

use App\Models\Counter;
use Illuminate\Support\Facades\DB;

class NumberGeneratorService
{
    public function nextInvoiceNumber(): string
    {
        $ym = now()->format('Y-m'); // 2026-03
        $key = "invoice:$ym";

        return DB::transaction(function () use ($key, $ym) {
            $counter = Counter::where('key', $key)->lockForUpdate()->first();

            if (! $counter) {
                $counter = Counter::create(['key' => $key, 'value' => 0]);
            }

            $counter->value += 1;
            $counter->save();

            return 'INV-' . now()->format('Ym') . '-' . str_pad((string)$counter->value, 6, '0', STR_PAD_LEFT);
        });
    }

    public function nextTransactionNumber(): string
    {
        $ymd = now()->format('Y-m-d'); // 2026-03-03
        $key = "trx:$ymd";

        return DB::transaction(function () use ($key, $ymd) {
            $counter = Counter::where('key', $key)->lockForUpdate()->first();

            if (! $counter) {
                $counter = Counter::create(['key' => $key, 'value' => 0]);
            }

            $counter->value += 1;
            $counter->save();

            return 'TRX-' . now()->format('Ymd') . '-' . str_pad((string)$counter->value, 6, '0', STR_PAD_LEFT);
        });
    }
}
