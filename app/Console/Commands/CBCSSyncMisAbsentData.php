<?php 

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CBCSSyncMisAbsentData extends Command
{
    protected $signature = 'sync:cbcs_mis_absent_data';
    protected $description = 'Sync attendance data between databases';

    protected $tableStats = [];
    protected $batchSize = 1000;
    protected $currentBatch = 0;
    protected $classEngagedCache = [];
    protected $classEngagedDetailsCache = [];

    public function __construct()
    {
        parent::__construct();
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');
    }

    public function handle()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $this->info('🚀 Starting CBCS MIS Absent Data Sync (Optimized)');
        $this->line('-------------------------------------');
        
        DB::beginTransaction();

        try {
            $this->initTableStats('cbsc_attendance_table');
            $this->initTableStats('cbsc_attendance_records');

            $this->preCacheClassEngagedData();
            $this->processAttendanceTable();
            $this->processAttendanceRecords();

            DB::commit();
            $this->showFinalStats();

        } catch (\Exception $e) {
            DB::rollBack();
            $this->handleError($e);
        }
    }

    private function preCacheClassEngagedData()
    {
        $this->info('Pre-caching class engaged data...');
        $classes = DB::connection('mysql2')->table('cbcs_class_engaged_course_wise_sync_test')
            ->select('id', 'remark1', 'engaged_by')
            ->get();
            
        foreach ($classes as $class) {
            $this->classEngagedCache[$class->remark1] = $class->id;
            $this->classEngagedDetailsCache[$class->remark1] = [
                'id' => $class->id,
                'engaged_by' => $class->engaged_by
            ];
        }
        
        $this->info("Cached " . count($this->classEngagedCache) . " class engaged records");
    }

    private function processAttendanceTable()
    {
        $this->info('Processing attendance table...');
        
        DB::connection('mysql')->table('cbsc_attendance_table')
            ->where('Class_attendance_status', 'done')
            ->orderBy('id')
            ->chunk($this->batchSize, function ($rows) {
                $this->currentBatch++;
                $this->info("\nProcessing Batch #{$this->currentBatch} of cbsc_attendance_table");
                
                $insertData = [];
                $updateData = [];
                $batchStats = [
                    'processed' => 0,
                    'inserted' => 0,
                    'updated' => 0,
                    'errors' => 0,
                    'cache_misses' => 0
                ];

                foreach ($rows as $row) {
                    try {
                        $section = $this->normalizeSection($row->section);
                        $groupNo = $row->group_no ?? 0;

                        $check = [
                            "session_year" => $row->session_year,
                            "session" => $row->session,
                            "course_code" => $row->course_code,
                            "engaged_by" => $row->engaged_by,
                            "date" => $row->date,
                            "class_no" => $row->class_periods,
                            "remark1" => $row->id
                        ];

                        $save = array_merge($check, [
                            "total_class" => $this->getClassCount($row) + 1,
                            "section" => $section,
                            "timestamp" => now(),
                            "remark2" => "By Cron",
                        ]);

                        if (isset($this->classEngagedCache[$row->id])) {
                            $updateData[] = ['data' => $save, 'where' => $check];
                        } else {
                            $insertData[] = $save;
                        }

                        $batchStats['processed']++;
                        $this->tableStats['cbsc_attendance_table']['processed']++;

                    } catch (\Exception $e) {
                        $batchStats['errors']++;
                        $this->tableStats['cbsc_attendance_table']['errors']++;
                        Log::error("Error processing attendance table row {$row->id}: " . $e->getMessage());
                    }
                }

                $this->bulkInsertOrUpdate($insertData, $updateData, $batchStats);
            });
    }

    private function processAttendanceRecords()
    {
        $this->info('Processing attendance records...');
        $this->currentBatch = 0;
        
        DB::connection('mysql')->table('cbsc_attendance_records')
            ->orderBy('id')
            ->chunk($this->batchSize, function ($rows) {
                $this->currentBatch++;
                $this->info("\nProcessing Batch #{$this->currentBatch} of cbsc_attendance_records");
                
                $insertData = [];
                $deleteConditions = [];
                $batchStats = [
                    'processed' => 0,
                    'inserted' => 0,
                    'deleted' => 0,
                    'errors' => 0,
                    'cache_misses' => 0
                ];

                foreach ($rows as $row) {
                    try {
                        if (!isset($this->classEngagedDetailsCache[$row->attendance_id])) {
                            $batchStats['cache_misses']++;
                            Log::warning("No matching class_engaged found for attendance_id {$row->attendance_id}.");
                            continue;
                        }

                        $engagedDetails = $this->classEngagedDetailsCache[$row->attendance_id];
                        
                        $condition = [
                            "class_engaged_id" => $engagedDetails['id'],
                            "admn_no" => $row->admn_no,
                            "marked_by" => $engagedDetails['engaged_by']
                        ];

                        if ($row->status == "0") {
                            $insertData[] = $condition;
                        } elseif ($row->status == "1") {
                            $deleteConditions[] = $condition;
                        }

                        $batchStats['processed']++;
                        $this->tableStats['cbsc_attendance_records']['processed']++;

                    } catch (\Exception $e) {
                        $batchStats['errors']++;
                        $this->tableStats['cbsc_attendance_records']['errors']++;
                        Log::error("Error processing attendance record {$row->id}: " . $e->getMessage());
                    }
                }

                $this->bulkProcessRecords($insertData, $deleteConditions, $batchStats);
                
                // Log cache miss information
                if ($batchStats['cache_misses'] > 0) {
                    $this->warn("  ⚠️ Cache misses: {$batchStats['cache_misses']} records skipped due to missing class_engaged data");
                }
            });
    }

    private function bulkInsertOrUpdate($insertData, $updateData, &$batchStats)
    {
        if (!empty($insertData)) {
            try {
                DB::connection('mysql2')->table('cbcs_class_engaged_course_wise_sync_test')
                    ->insert($insertData);
                
                $insertCount = count($insertData);
                $batchStats['inserted'] += $insertCount;
                $this->tableStats['cbsc_attendance_table']['inserted'] += $insertCount;
                
                $this->info("  → Inserted {$insertCount} new records");
            } catch (\Exception $e) {
                $errorCount = count($insertData);
                $batchStats['errors'] += $errorCount;
                $this->tableStats['cbsc_attendance_table']['errors'] += $errorCount;
                Log::error("Insert failed: " . $e->getMessage());
            }
        }

        if (!empty($updateData)) {
            $updateCount = 0;
            foreach ($updateData as $update) {
                try {
                    DB::connection('mysql2')->table('cbcs_class_engaged_course_wise_sync_test')
                        ->where($update['where'])
                        ->update($update['data']);
                    $updateCount++;
                } catch (\Exception $e) {
                    $batchStats['errors']++;
                    $this->tableStats['cbsc_attendance_table']['errors']++;
                    Log::error("Update failed: " . $e->getMessage());
                }
            }
            
            $batchStats['updated'] += $updateCount;
            $this->tableStats['cbsc_attendance_table']['updated'] += $updateCount;
            $this->info("  → Updated {$updateCount} existing records");
        }

        $this->logBatchStats($batchStats);
    }

    private function bulkProcessRecords($insertData, $deleteConditions, &$batchStats)
    {
        if (!empty($insertData)) {
            try {
                $result = DB::connection('mysql2')->table('cbcs_absent_table_course_wise_sync_test')
                    ->insertOrIgnore($insertData);
                
                $insertCount = count($insertData);
                $batchStats['inserted'] += $insertCount;
                $this->tableStats['cbsc_attendance_records']['inserted'] += $insertCount;
                
                $this->info("  → Attempted to insert {$insertCount} absent records");
            } catch (\Exception $e) {
                $errorCount = count($insertData);
                $batchStats['errors'] += $errorCount;
                $this->tableStats['cbsc_attendance_records']['errors'] += $errorCount;
                Log::error("Insert failed: " . $e->getMessage());
            }
        }

        if (!empty($deleteConditions)) {
            try {
                $query = DB::connection('mysql2')->table('cbcs_absent_table_course_wise_sync_test');
                
                foreach ($deleteConditions as $condition) {
                    $query->orWhere(function($q) use ($condition) {
                        $q->where('class_engaged_id', $condition['class_engaged_id'])
                          ->where('admn_no', $condition['admn_no'])
                          ->where('marked_by', $condition['marked_by']);
                    });
                }
                
                $deleteCount = $query->delete();
                $batchStats['deleted'] += $deleteCount;
                $this->tableStats['cbsc_attendance_records']['deleted'] += $deleteCount;
                
                $this->info("  → Deleted {$deleteCount} present records");
            } catch (\Exception $e) {
                $errorCount = count($deleteConditions);
                $batchStats['errors'] += $errorCount;
                $this->tableStats['cbsc_attendance_records']['errors'] += $errorCount;
                Log::error("Delete failed: " . $e->getMessage());
            }
        }

        $this->logBatchStats($batchStats);
    }

    private function normalizeSection($section)
    {
        $section = strtoupper(trim($section ?? ''));
        return (strlen($section) > 1 || $section === 'N/A' || $section === 'null') ? null : $section;
    }

    private function getClassCount($row)
    {
        return DB::connection('mysql2')->table('cbcs_class_engaged_course_wise_sync_test')
            ->where('course_code', $row->course_code)
            ->where('session', $row->session)
            ->where('group_no', $row->group_no ?? 0)
            ->where('session_year', $row->session_year)
            ->where('engaged_by', $row->engaged_by)
            ->count();
    }

    private function logBatchStats($stats)
    {
        $output = "  ✔ Batch stats: Processed: {$stats['processed']}, Inserted: {$stats['inserted']}";
        
        if (isset($stats['updated'])) {
            $output .= ", Updated: {$stats['updated']}";
        }
        
        if (isset($stats['deleted'])) {
            $output .= ", Deleted: {$stats['deleted']}";
        }
        
        $output .= ", Errors: {$stats['errors']}";
        
        if (isset($stats['cache_misses'])) {
            $output .= ", Cache Misses: {$stats['cache_misses']}";
        }
        
        $this->line($output);
        Log::info("Batch #{$this->currentBatch} summary", $stats);
    }

    private function initTableStats($tableName)
    {
        $this->tableStats[$tableName] = [
            'processed' => 0,
            'inserted' => 0,
            'updated' => 0,
            'deleted' => 0,
            'errors' => 0,
            'cache_misses' => 0
        ];
    }

    private function showFinalStats()
    {
        $this->line('-------------------------------------');
        $this->info('✅ Database sync completed successfully.');
        $this->line('📊 Sync Statistics:');
        
        $this->table(
            ['Table', 'Processed', 'Inserted', 'Updated', 'Deleted', 'Errors', 'Cache Misses'],
            [
                [
                    'cbcs_class_engaged_course_wise_sync_test',
                    $this->tableStats['cbsc_attendance_table']['processed'],
                    $this->tableStats['cbsc_attendance_table']['inserted'],
                    $this->tableStats['cbsc_attendance_table']['updated'],
                    '-',
                    $this->tableStats['cbsc_attendance_table']['errors'],
                    $this->tableStats['cbsc_attendance_table']['cache_misses'] ?? '-'
                ],
                [
                    'cbcs_absent_table_course_wise_sync_test',
                    $this->tableStats['cbsc_attendance_records']['processed'],
                    $this->tableStats['cbsc_attendance_records']['inserted'],
                    '-',
                    $this->tableStats['cbsc_attendance_records']['deleted'],
                    $this->tableStats['cbsc_attendance_records']['errors'],
                    $this->tableStats['cbsc_attendance_records']['cache_misses'] ?? '-'
                ]
            ]
        );
    }

    private function handleError(\Exception $e)
    {
        $errorMsg = '❌ Database sync failed: ' . $e->getMessage();
        $this->error($errorMsg);
        Log::error($errorMsg, [
            'exception' => $e,
            'stats' => $this->tableStats
        ]);
    }
}