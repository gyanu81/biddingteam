<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Attendance; // If you use Eloquent models for attendance

class SyncAttendanceUpdate_nep extends Command
{
    protected $signature = 'sync:attendance-update_nep';
    protected $description = 'Sync attendance data with session Winter for the year 2024-2025';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        ini_set('memory_limit', '-1'); // Remove memory limit
        ini_set('max_execution_time', 0); // No time limit for execution

        $session = 'Winter'; // Hardcoding the session name
        $sessionYear = '2024-2025'; // Hardcoding the session year

        Log::info("Starting attendance update for session: {$session} and year: {$sessionYear}");

        $updateCount = 0;
        $deleteCount = 0;
        $deletedData = [];

        try {
            DB::beginTransaction(); // Start transaction

            // Fetching attendance records based on session and session year
            $attendanceRecords = DB::table('nep_attendance_table')
                ->where('session', $session)
                ->where('session_year', $sessionYear)
                ->where('Class_attendance_status', 'done')
                ->orderBy('id') // Ensure ordered chunking
                ->get();

            Log::info("Total attendance records found: " . $attendanceRecords->count());

            foreach ($attendanceRecords as $attendanceRecord) {
                Log::info("Processing attendance record ID: {$attendanceRecord->id}");

                // Fetch students for this attendance record
                $allStudents = DB::table('nep_attendance_records')
                    ->where('attendance_id', $attendanceRecord->id)
                    ->get();

                Log::info("Fetched students for attendance ID: {$attendanceRecord->id} with student count: " . $allStudents->count());

                // Fetch class engaged record
                $classEngagedRecord = DB::table('nep_class_engaged_course_wise')
                    ->where('session_year', $attendanceRecord->session_year)
                    ->where('session', $attendanceRecord->session)
                    ->where('course_code', $attendanceRecord->course_code)
                    ->where('engaged_by', $attendanceRecord->engaged_by)
                    ->where('date', $attendanceRecord->date)
                    ->where('class_no', $attendanceRecord->class_periods)
                    ->first();

                if ($classEngagedRecord) {
                    Log::info("Class engaged record found for ID: {$classEngagedRecord->id}");

                    // Update class engaged record
                    DB::table('nep_class_engaged_course_wise')
                        ->where('id', $classEngagedRecord->id)
                        ->update(['remark2' => $attendanceRecord->id]);

                    $updateCount++;
                    Log::info("Updated class engaged course record ID: {$classEngagedRecord->id}");

                    foreach ($allStudents as $presentStudent) {
                        if ($presentStudent->status == 1) {
                            $deletedRows = DB::table('nep_absent_table_course_wise')
                                ->where('class_engaged_id', $classEngagedRecord->id)
                                ->where('admn_no', $presentStudent->admn_no)
                                ->delete();

                            if ($deletedRows) {
                                $deleteCount++;
                                $deletedData[] = [
                                    'class_engaged_id' => $classEngagedRecord->id,
                                    'admn_no' => $presentStudent->admn_no
                                ];
                                Log::info("Deleted from nep_absent_table_course_wise - admn_no: {$presentStudent->admn_no}");
                            }
                        }
                    }
                } else {
                    Log::warning("No class engaged record found for attendance ID: {$attendanceRecord->id}");
                }
            }

            DB::commit(); // Commit transaction

            Log::info("Attendance update completed successfully.");
            $this->info("Attendance update completed successfully. Updated: {$updateCount}, Deleted: {$deleteCount}");
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction on error

            Log::error("Error during attendance update: {$e->getMessage()}");
            $this->error("Error during attendance update: {$e->getMessage()}");
        }
    }
}
