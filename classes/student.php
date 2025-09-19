<?php
require_once "user.php";

class Student extends User {

    // File attendance with late and end_time calculation
    public function fileAttendance($student_id){

        // Get student's course start and end times
        $sql = "SELECT c.start_time, c.end_time
                FROM users u
                JOIN courses c ON u.course = c.name
                WHERE u.id = ?";
        $row = $this->query($sql, [$student_id])->fetch(PDO::FETCH_ASSOC);

        $startTimeStr = $row['start_time'] ?? '08:00:00';
        $endTimeStr   = $row['end_time'] ?? '09:00:00';

        // Current datetime
        $now = new DateTime();

        // Build today's start and end datetime
        $startTime = DateTime::createFromFormat('Y-m-d H:i:s', date('Y-m-d').' '.$startTimeStr);
        if(!$startTime) $startTime = new DateTime(date('Y-m-d').' 08:00:00');

        $endTime = DateTime::createFromFormat('Y-m-d H:i:s', date('Y-m-d').' '.$endTimeStr);
        if(!$endTime) $endTime = new DateTime(date('Y-m-d').' 09:00:00');

        // 5 minutes grace for late
        $lateTime = clone $startTime;
        $lateTime->modify('+5 minutes');

        // Determine status
        if($now > $endTime){
            $status = 'Absent';
            $isLate = 0; // too late, marked absent
        } elseif($now > $lateTime){
            $status = 'Present';
            $isLate = 1; // late but still present
        } else {
            $status = 'Present';
            $isLate = 0; // on time
        }

        // Insert attendance
        $this->query(
            "INSERT INTO attendance(student_id, date, status, is_late) VALUES(?, ?, ?, ?)",
            [$student_id, $now->format('Y-m-d H:i:s'), $status, $isLate]
        );
    }

    // Get student attendance history
    public function history($student_id){
        $sql = "SELECT a.date, a.status, a.is_late, c.start_time, c.end_time
                FROM attendance a
                JOIN users u ON a.student_id = u.id
                JOIN courses c ON u.course = c.name
                WHERE a.student_id = ?
                ORDER BY a.date DESC";
        $stmt = $this->query($sql, [$student_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get excuse status for a specific date ADDED
    public function getExcuseStatus($student_id, $attendance_date) {
        $sql = "SELECT status 
                FROM excuse_letters 
                WHERE student_id = ? 
                AND attendance_date = ?";
        $stmt = $this->query($sql, [$student_id, $attendance_date]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null; // explicitly return null if nothing found
    }


    // Submit an excuse letter ADDED
    public function submitExcuse($student_id, $attendance_date, $reason) {
        $sql = "INSERT INTO excuse_letters (student_id, attendance_date, reason) VALUES (?, ?, ?)";
        $this->query($sql, [$student_id, $attendance_date, $reason]);
    }

}
