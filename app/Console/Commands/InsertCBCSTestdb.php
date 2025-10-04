<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InsertCBCSTestdb extends Command
{
    protected $signature = 'cbcs:insert-testdata';
    protected $description = 'Sync attendance data with session Winter for the year 2024-2025';

    public function handle()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $insertCount = 0;
        $duplicateCount = 0;
        $processedStudents = 0;

        // Listen to SQL queries and show in terminal
        DB::listen(function ($query) {
            $sql = vsprintf(str_replace('?', "'%s'", $query->sql), $query->bindings);
            Log::info("Query Executed: " . $sql);
       
        });

        try {
            DB::beginTransaction();

            $attendanceRecords = DB::table('cbsc_attendance_table_test')
                ->where('Class_attendance_status', 'done')
                ->orderBy('id')
                ->get();

            $this->line("[INFO] Total attendance records found: " . $attendanceRecords->count());
            Log::info("Total attendance records found: " . $attendanceRecords->count());

            foreach ($attendanceRecords as $attendanceRecord) {
                $exists = DB::table('cbsc_attendance_table')
                    ->where('session_year', $attendanceRecord->session_year)
                    ->where('session', $attendanceRecord->session)
                    ->where('course_code', $attendanceRecord->course_code)
                    ->where('engaged_by', $attendanceRecord->engaged_by)
                    ->where('date', $attendanceRecord->date)
                    ->where('class_periods', $attendanceRecord->class_periods)
                    ->exists();

                if ($exists) {
                    $msg = "Duplicate skipped | ID: {$attendanceRecord->id} | Engaged By: {$attendanceRecord->engaged_by} | Course Code: {$attendanceRecord->course_code}";
                    Log::info($msg);
                    $this->line("[INFO] $msg");
                    $duplicateCount++;
                    continue;
                }

                $attendanceId = DB::table('cbsc_attendance_table')->insertGetId([
                    'date' => $attendanceRecord->date,
                    'class_periods' => $attendanceRecord->class_periods,
                    'session' => $attendanceRecord->session,
                    'session_year' => $attendanceRecord->session_year,
                    'course_code' => $attendanceRecord->course_code,
                    'engaged_by' => $attendanceRecord->engaged_by,
                    'create_by' => $attendanceRecord->create_by ?? $attendanceRecord->engaged_by,
                    'class_radius' => $attendanceRecord->class_radius,
                    'class_otp' => $attendanceRecord->class_otp,
                    'class_otp_time' => $attendanceRecord->class_otp_time,
                    'latitude' => $attendanceRecord->latitude,
                    'longitude' => $attendanceRecord->longitude,
                    'group_no' => $attendanceRecord->group_no ?? '0',
                    'map_id' => $attendanceRecord->map_id ?? 'N/A',
                    'section' => $attendanceRecord->section ?? '',
                    'total_class' => 7,
                    'created_at' => $attendanceRecord->created_at,
                    'updated_at' => $attendanceRecord->updated_at,
                ]);

                $this->line("[INFO] Inserted attendance ID: {$attendanceId} | Engaged By: {$attendanceRecord->engaged_by} | Course Code: {$attendanceRecord->course_code}");
                Log::info("Inserted attendance ID: {$attendanceId} | Engaged By: {$attendanceRecord->engaged_by} | Course Code: {$attendanceRecord->course_code}");

                $students = DB::table('cbsc_attendance_records_test')
                    ->where('attendance_id', $attendanceRecord->id)
                    ->get();

                $studentData = [];
                foreach ($students as $student) {
                    $studentData[] = [
                        'attendance_id' => $attendanceId,
                        'date' => $student->date,
                        'admn_no' => $student->admn_no,
                        'status' => $student->status,
                        'remark2' => $student->remark2,
                        'latitude' => $student->latitude,
                        'longitude' => $student->longitude,
                        'section' => $student->section ?? '',
                        'sub_offered_id' => 7,
                        'timestamp' => $student->timestamp,
                        'created_at' => $student->created_at,
                        'updated_at' => $student->updated_at,
                    ];
                }

                if (!empty($studentData)) {
                    DB::table('cbsc_attendance_records')->insert($studentData);
                    $processedStudents += count($studentData);

                    $this->line("[INFO] Inserted " . count($studentData) . " student records for Attendance ID: {$attendanceId}");
                    Log::info("Inserted " . count($studentData) . " student records for Attendance ID: {$attendanceId}");
                }

                $insertCount++;
            }

            DB::commit();

            $msg = "Insert completed: Records Inserted = {$insertCount}, Students = {$processedStudents}, Duplicates Skipped = {$duplicateCount}";
            Log::info($msg);
            $this->line("[INFO] $msg");
            $this->info("Success: {$insertCount} records, {$processedStudents} students, {$duplicateCount} duplicates skipped");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Sync failed: " . $e->getMessage());
            $this->error("Error: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
