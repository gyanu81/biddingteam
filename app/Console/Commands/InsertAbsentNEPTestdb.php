<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InsertAbsentNEPTestdb extends Command
{
    protected $signature = 'nepInsertAbsentNEPestdb';
    protected $description = 'Sync attendance data with session Winter for the year 2024-2025';

    public function handle()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        DB::listen(function ($query) {
            $sql = vsprintf(str_replace('?', "'%s'", $query->sql), $query->bindings);
            Log::info("Query Executed: " . $sql);
        });

        try {
            DB::beginTransaction();

            $attendanceRecords = DB::table('nep_attendance_table')
                ->where('Class_attendance_status', 'pending')
                ->where('total_class', '7')
                ->orderBy('id')
                ->get();

            $this->info("[INFO] Total attendance records found: " . $attendanceRecords->count());
            Log::info("Total attendance records found: " . $attendanceRecords->count());

            foreach ($attendanceRecords as $attendanceRecord) {
                $session = $attendanceRecord->session;
                $sessionYear = $attendanceRecord->session_year;
                $classPeriods = $attendanceRecord->class_periods;
                $pro_id = $attendanceRecord->engaged_by;
                $date = $attendanceRecord->date;
                $map_id = strtoupper(trim($attendanceRecord->map_id));
                $map_id = ($map_id === 'N/A' || $map_id === 'null') ? null : $map_id;
                $groupNo = $attendanceRecord->group_no ?? 0;

                Log::info('Attendance record found', ['group_no' => $groupNo]);

                // Count previously done classes
                $previouslyDoneClassesCount = DB::table('nep_class_engaged_course_wise')
                    ->where('course_code', $attendanceRecord->course_code)
                    ->where('session', $session)
                    ->where('group_no', $groupNo)
                    ->where('session_year', $sessionYear)
                    ->where('engaged_by', $pro_id)
                    ->count();

                Log::info('Previously done classes count', ['count' => $previouslyDoneClassesCount]);

                // Update attendance status
                DB::table('nep_attendance_table')
                    ->where('id', $attendanceRecord->id)
                    ->update(['Class_attendance_status' => 'done']);

                // Fetch student attendance records
                $studentAttendanceRecords = DB::table('nep_attendance_records')
                    ->where('attendance_id', $attendanceRecord->id)
                    ->get();

                if ($studentAttendanceRecords->isEmpty()) {
                    Log::warning('No student attendance records found', ['attendance_id' => $attendanceRecord->id]);
                    continue;
                }

                // Prepare absent students list
                $absentStudents = [];
                foreach ($studentAttendanceRecords as $studentAttendance) {
                    if ($studentAttendance->status == '0') {
                        $absentStudents[] = [
                            'admn_no' => $studentAttendance->admn_no,
                            'status' => $studentAttendance->status,
                            'class_periods' => $classPeriods,
                        ];
                    }
                }

                Log::info('Absent students identified', ['count' => count($absentStudents)]);

                // Format section
                $section = strtoupper(trim($attendanceRecord->section));
                $section = (strlen($section) > 1 || $section === 'N/A' || $section === 'null') ? null : $section;

                // Check if the class is already inserted
                $existingClass = DB::table('nep_class_engaged_course_wise')->where([
                    ['session_year', '=', $sessionYear],
                    ['session', '=', $session],
                    ['course_code', '=', $attendanceRecord->course_code],
                    ['engaged_by', '=', $pro_id],
                    ['date', '=', $date],
                    ['group_no', '=', $groupNo],
                    ['map_id', '=', $map_id],
                    ['class_no', '=', $classPeriods],
                    ['remark1', '=', $attendanceRecord->id],
                ])->first();

                if ($existingClass) {
                    Log::info('Class already exists. Skipping class insertion.', ['attendance_id' => $attendanceRecord->id]);
                    $classEngagedId = $existingClass->id;
                } else {
                    // Insert into cbcs_class_engaged_course_wise
                    $classEngagedId = DB::table('nep_class_engaged_course_wise')->insertGetId([
                        'session_year' => $sessionYear,
                        'session' => $session,
                        'course_code' => $attendanceRecord->course_code,
                        'engaged_by' => $pro_id,
                        'date' => $date,
                        'group_no' => $groupNo,
                        'map_id' => $map_id,
                        'class_no' => $classPeriods,
                        'total_class' => $previouslyDoneClassesCount + 1,
                        'section' => $section,
                        'remark2' => 'testdb',
                        'remark1' => $attendanceRecord->id,
                        'timestamp' => now()
                    ]);
                    Log::info('Class inserted', ['class_engaged_id' => $classEngagedId]);
                }

                // Insert absent students if not already inserted
                foreach ($absentStudents as $absentStudent) {
                    $alreadyExists = DB::table('nep_absent_table_course_wise')->where([
                        ['class_engaged_id', '=', $classEngagedId],
                        ['admn_no', '=', $absentStudent['admn_no']],
                    ])->exists();

                    if (!$alreadyExists) {
                        DB::table('nep_absent_table_course_wise')->insert([
                            'class_engaged_id' => $classEngagedId,
                            'admn_no' => $absentStudent['admn_no'],
                            'marked_by' => $pro_id,
                            'status' => $absentStudent['status'],
                        ]);
                        Log::info('Absent student inserted', ['admn_no' => $absentStudent['admn_no']]);
                    } else {
                        Log::info('Absent student already exists', ['admn_no' => $absentStudent['admn_no']]);
                    }
                }
            }

            DB::commit();
            $this->info("Attendance sync completed successfully.");
            Log::info("Attendance sync completed successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update attendance', [
                'error' => $e->getMessage(),
            ]);
            $this->error("An error occurred while processing: " . $e->getMessage());
        }

        return 0;
    }
}
