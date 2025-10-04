<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class SyncDatabaseTables extends Command
{
    protected $signature = 'sync:databases';
    protected $description = 'Sync data between mysql2 and mysql databases with detailed logging';

    public function handle()
    {
        ini_set('memory_limit', '-1'); // Remove memory limit
        ini_set('max_execution_time', 0); // No time limit for execution

        DB::beginTransaction();

        try {
            $tablesToSync = [
                'cbcs_optional_mapping',
                'cbcs_optional_mapping_desc',
                'cbcs_stu_course',
                'cbcs_subject_offered',
                'cbcs_subject_offered_desc',
                'mis_session',
                'mis_session_year',
                'nep_optional_mapping',
                'nep_optional_mapping_desc',
                'nep_pre_stu_course',
                'nep_stu_course',
                'nep_subject_offered',
                'nep_subject_offered_desc',
                'nep_reg_form',
                'pre_stu_course',
                'reg_regular_form',
                'users',
                'user_details',
                'user_other_details',
            ];

            foreach ($tablesToSync as $table) {
                $this->syncTable('mysql2', 'mysql', $table);
            }

            // Additional sync from mysql to mysql2
           // $tablesFromMysqlToMysql2 = [
               // 'cbcs_absent_table_course_wise',
               // 'cbcs_class_engaged_course_wise',
                //'nep_absent_table_course_wise',
               // 'nep_class_engaged_course_wise',
           // ];

           // foreach ($tablesFromMysqlToMysql2 as $table) {
           //     $this->syncTable('mysql', 'mysql2', $table);
          //  }





     // Additional sync from mysql to mysql2 test
            $tablesFromMysqlToMysql2 = [
               'nep_attendance_table',
                'nep_attendance_records',
                'cbsc_attendance_table',
               'cbsc_attendance_records',
            ];

           foreach ($tablesFromMysqlToMysql2 as $table) {
              $this->syncTable('mysql', 'mysql2', $table);
           }
//end test
            DB::commit();
            Log::info('✅ Database sync completed successfully.');
            $this->info('✅ Database sync completed successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Database sync failed: ' . $e->getMessage());
            $this->error('❌ Database sync failed: ' . $e->getMessage());
        }
    }

private function syncTable($fromConnection, $toConnection, $table)
{
    DB::beginTransaction(); // Start transaction

    try {
        $primaryKeys = [
            'cbcs_subject_offered_desc' => 'desc_id',
            'nep_subject_offered_desc' => 'desc_id',
            'reg_regular_form' => 'form_id',
            'nep_reg_form' => 'form_id',
        ];

        $primaryKey = $primaryKeys[$table] ?? 'id';

        if (!Schema::connection($fromConnection)->hasColumn($table, $primaryKey)) {
            Log::error("⚠️ Table {$table} does not have column {$primaryKey}. Skipping sync.");
            return;
        }

        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Get counts before syncing
        $sourceCount = DB::connection($fromConnection)->table($table)->count();
        $destinationCount = DB::connection($toConnection)->table($table)->count();
        Log::info("📊 [{$table}] Before Sync: Source ({$sourceCount}), Destination ({$destinationCount})");

        $batchSize = 500;
        $dataBatch = [];

        // Get all existing primary keys from the source in chunks
        $sourceIds = [];
   DB::connection($fromConnection)->table($table)
    ->select($primaryKey)
    ->orderBy($primaryKey)
    ->chunk($batchSize, function ($rows) use (&$sourceIds, $primaryKey) { 
        foreach ($rows as $row) {
            $sourceIds[] = $row->{$primaryKey}; // ✅ Now it will work
        }
    });

        // Sync data (insert or update)
       DB::connection($fromConnection)->table($table)
    ->orderBy($primaryKey)
    ->cursor()
    ->each(function ($row) use ($toConnection, $table, $primaryKey, &$dataBatch, $batchSize) { 
        $dataBatch[] = (array) $row;


                if (count($dataBatch) >= $batchSize) {
                    DB::connection($toConnection)->table($table)->upsert($dataBatch, [$primaryKey]);
                    $dataBatch = [];
                }
            });

        if (!empty($dataBatch)) {
            DB::connection($toConnection)->table($table)->upsert($dataBatch, [$primaryKey]);
        }

        // Delete old records in chunks
      // Delete old records in smaller batches to avoid too many placeholders
$deletedCount = 0;

// Allow deletions only if syncing from mysql2 to mysql
if ($fromConnection === 'mysql2' && $toConnection === 'mysql') {
    $deleteBatchSize = 100; // Adjust batch size to avoid placeholder limit

    $existingDestinationIds = DB::connection($toConnection)
        ->table($table)
        ->select($primaryKey)
        ->pluck($primaryKey)
        ->toArray();

    // Get IDs to delete
    $idsToDelete = array_diff($existingDestinationIds, $sourceIds);
    $chunks = array_chunk($idsToDelete, $deleteBatchSize);

    foreach ($chunks as $chunk) {
        DB::connection($toConnection)->table($table)
            ->whereIn($primaryKey, $chunk)
            ->delete();
        $deletedCount += count($chunk);
    }
}

            

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get count after syncing
        $newDestinationCount = DB::connection($toConnection)->table($table)->count();
        $insertedCount = $newDestinationCount - $destinationCount;

        Log::info("📊 [{$table}] After Sync: Source ({$sourceCount}), Destination ({$newDestinationCount})");
        Log::info("✅ [{$table}] Inserted: {$insertedCount} new records, Deleted: {$deletedCount} old records");

        $this->info("✔ Synced table: {$table} - New Inserts: {$insertedCount}, Deleted: {$deletedCount}");

        DB::commit(); // Commit transaction

    } catch (\Exception $e) {
        DB::rollBack(); // Rollback transaction on error
        Log::error("❌ Error syncing {$table}: " . $e->getMessage());
    }
}

}