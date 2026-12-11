<?php

namespace App\Jobs;

use App\Imports\ProductsImport;
use App\Models\ProductImport;
use App\Support\Catalog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Manager\SharedStringsCaching\CachingStrategyFactory;
use OpenSpout\Reader\XLSX\Manager\SharedStringsCaching\MemoryLimit;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;

/**
 * Badi Excel/CSV file ko background me import karta hai.
 * Chalane ke liye queue worker zaroori hai:  php artisan queue:work --timeout=0
 *
 * File OpenSpout se "stream" hoti hai (row by row), poori file RAM me nahi aati.
 * Sirf PEHLI sheet import hoti hai.
 */
class ImportProductsJob implements ShouldQueue
{
    use Queueable;

    public $tries = 1;      // fail ho to dobara mat chalao (aadhe data pe dobara chalna confusing hai)
    public $timeout = 0;    // badi file me kai minute lag sakte hain

    private const BATCH = 200;       // itni rows ek DB transaction me
    private const MAX_ERRORS = 100;  // isse zyada errors save nahi karte

    public function __construct(public int $importId)
    {
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(0);

        $import = ProductImport::findOrFail($this->importId);
        $path = Storage::disk('local')->path($import->file_path);

        $import->update(['status' => 'counting', 'started_at' => now(), 'message' => null]);
        Log::info("Product import #{$import->id} started", ['file' => $import->file_name]);

        // 1) Pehle rows gin lo, taaki progress % dikha sakein
        $total = 0;
        $this->eachRow($path, function () use (&$total) {
            $total++;
        });
        $import->update(['status' => 'processing', 'total_rows' => max(0, $total - 1)]); // -1 = heading row

        // 2) Ab asli import
        $importer = new ProductsImport();
        $headings = null;
        $counts = ['processed_rows' => 0, 'created_count' => 0, 'updated_count' => 0, 'failed_count' => 0];
        $errors = [];

        DB::beginTransaction();

        $this->eachRow($path, function (array $cells, int $rowNumber) use (&$headings, &$counts, &$errors, $importer, $import) {
            if ($headings === null) {
                $headings = array_map([ProductsImport::class, 'headingKey'], $cells);
                return;
            }

            // Heading ke naam ko key bana do: ['product_name' => '...', 'brand' => '...']
            $row = [];
            foreach ($headings as $i => $key) {
                if ($key !== '') {
                    $row[$key] = $cells[$i] ?? null;
                }
            }

            try {
                $result = $importer->importRow($row);
                if ($result === 'created') {
                    $counts['created_count']++;
                } elseif ($result === 'updated') {
                    $counts['updated_count']++;
                }
            } catch (\Throwable $e) {
                $counts['failed_count']++;
                if (count($errors) < self::MAX_ERRORS) {
                    $errors[] = "Row {$rowNumber}: " . Str::limit($e->getMessage(), 200);
                }
            }

            $counts['processed_rows']++;

            // Har BATCH rows pe commit + progress save
            if ($counts['processed_rows'] % self::BATCH === 0) {
                DB::commit();
                $import->update($counts + ['errors' => $errors]);
                DB::beginTransaction();
            }
        });

        DB::commit();

        $import->update($counts + [
            'errors' => $errors,
            'status' => 'completed',
            'finished_at' => now(),
        ]);

        Storage::disk('local')->delete($import->file_path);
        Catalog::flush(); // frontend menu/counts refresh
        Log::info("Product import #{$import->id} completed", $counts);
    }

    /**
     * Job crash ho jaaye (memory, DB down, waghera) to status "failed" kar do,
     * warna progress bar hamesha "processing" pe atka rahega.
     */
    public function failed(?\Throwable $e)
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        ProductImport::whereKey($this->importId)->update([
            'status' => 'failed',
            'message' => Str::limit($e?->getMessage() ?? 'Unknown error', 500),
            'finished_at' => now(),
        ]);

        Log::error("Product import #{$this->importId} failed", ['error' => $e?->getMessage()]);
    }

    /**
     * Pehli sheet ki har row pe $callback(array $cells, int $rowNumber) chalata hai.
     */
    private function eachRow(string $path, callable $callback)
    {
        if (Str::endsWith(strtolower($path), ['.csv', '.txt'])) {
            $reader = new CsvReader();
        } else {
            // OpenSpout default me badi file ki strings disk pe cache karta hai (bahut slow).
            // Hum use RAM me rakhne ko bolte hain: 14 MB file pe ~4 min se ~25 sec.
            $reader = new XlsxReader(null, new CachingStrategyFactory(new MemoryLimit('64G')));
        }

        $reader->open($path);

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $rowNumber => $row) {
                    $callback($row->toArray(), $rowNumber);
                }
                break; // sirf pehli sheet
            }
        } finally {
            $reader->close();
        }
    }
}
