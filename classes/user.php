<?php
require_once "database.php";

// User class extends the Database class to access database operations
class User extends Database {

    // Register a new user with optional course and year_level
    public function register($username, $password, $role, $course = null, $year = null){
        // Hash the password before storing it
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user data into the users table
        $this->query(
            "INSERT INTO users(username, password, role, course, year_level) VALUES(?,?,?,?,?)",
            [$username, $hash, $role, $course, $year]
        );
    }

    // Login function: verifies username and password
    public function login($username, $password){
        // Fetch user record by username
        $stmt = $this->query("SELECT * FROM users WHERE username=?", [$username]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verify the password hash and return user data if valid
        if($u && password_verify($password, $u['password'])) return $u;
        
        // Return false if login fails
        return false;
    }
}
