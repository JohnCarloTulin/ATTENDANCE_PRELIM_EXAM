<?php
require_once "user.php";

// Admin class inherits from User class
class Admin extends User {
    
    // Add a new course to the database
    public function addCourse($name, $start_time, $end_time){
        $this->query("INSERT INTO courses(name, start_time, end_time) VALUES(?,?,?)", [$name, $start_time, $end_time]);
    }

    // Edit an existing course's details
    public function editCourse($id, $name, $start_time, $end_time){
        $this->query("UPDATE courses SET name=?, start_time=?, end_time=? WHERE id=?", [$name, $start_time, $end_time, $id]);
    }

    // Retrieve all courses from the database
    public function getCourses(){
        return $this->query("SELECT id, name, start_time, end_time FROM courses")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Delete a course by its ID
    public function deleteCourse($id){
        $sql = "DELETE FROM courses WHERE id = ?";
        $this->query($sql, [$id]);
    }

    // View attendance (handles filtering by course, year, or both)
    public function viewFilteredAttendance($course = "", $year = "")
    {
        $sql = "SELECT u.username, u.course, u.year_level, a.date, a.status, a.is_late
                FROM attendance a
                INNER JOIN users u ON a.student_id = u.id
                WHERE 1"; // always true - allows adding filters dynamically

        $params = [];

        if (!empty($course)) {
            $sql .= " AND u.course = ?";
            $params[] = $course;
        }

        if (!empty($year)) {
            $sql .= " AND u.year_level = ?";
            $params[] = (int)$year;
        }

        $sql .= " ORDER BY a.date DESC";

        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Added
    public function updateExcuseStatus($id, $status) {
        $this->query("UPDATE excuse_letters SET status=? WHERE id=?", [$status, $id]);
    }

    // Added
    public function getAllExcuses() {
        $sql = "SELECT e.*, u.username 
                FROM excuse_letters e
                JOIN users u ON e.student_id = u.id
                ORDER BY e.created_at DESC";
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFilteredExcuses($course = "", $year = "") {
        $sql = "SELECT e.*, u.username, u.course, u.year_level
                FROM excuse_letters e
                JOIN users u ON e.student_id = u.id
                WHERE 1"; // always true, so we can append filters

        $params = [];

        if (!empty($course)) {
            $sql .= " AND u.course = ?";
            $params[] = $course;
        }

        if (!empty($year)) {
            $sql .= " AND u.year_level = ?";
            $params[] = (int)$year;
        }

        $sql .= " ORDER BY e.created_at DESC";

        // Use the query() function from Database class
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Delete excuse letter by ID
    public function deleteExcuse($id) {
        $this->query("DELETE FROM excuse_letters WHERE id=?", [$id]);
    }

    // Update excuse letter reason or date
    public function editExcuse($id, $date, $reason, $status) {
        $this->query("UPDATE excuse_letters SET attendance_date=?, reason=?, status=? WHERE id=?", [$date, $reason, $status, $id]);
    }

}
