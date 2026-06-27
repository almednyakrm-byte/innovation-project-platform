<?php
// auth.php

// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Define a function to handle user registration
function registerUser($username, $email, $password) {
    // Prepare the SQL statement to insert a new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    
    // Hash the password using password_hash() for secure storage
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Bind the input parameters to the prepared statement
    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    
    // Execute the prepared statement
    $stmt->execute();
    
    // Close the prepared statement
    $stmt->close();
}

// Define a function to handle user login
function loginUser($username, $password) {
    // Prepare the SQL statement to select a user by username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    
    // Bind the input parameter to the prepared statement
    $stmt->bind_param("s", $username);
    
    // Execute the prepared statement
    $stmt->execute();
    
    // Store the result in a variable
    $result = $stmt->get_result();
    
    // Fetch the user data from the result
    $user = $result->fetch_assoc();
    
    // Close the prepared statement
    $stmt->close();
    
    // Check if the user exists and password is correct
    if ($user && password_verify($password, $user['password'])) {
        // If the password is correct, start a new session and store the user data
        session_start();
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        return true;
    } else {
        return false;
    }
}

// Define a function to handle user logout
function logoutUser() {
    // Destroy the current session
    session_destroy();
}

// Define a function to check the current session status
function checkSessionStatus() {
    // Check if the session is started and user data is stored
    if (isset($_SESSION['username']) && isset($_SESSION['email'])) {
        return true;
    } else {
        return false;
    }
}

// Handle AJAX requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    // Check the current session status
    if (isset($_GET['action']) && $_GET['action'] === 'checkSession') {
        echo json_encode(checkSessionStatus());
    }
    // Handle user login
    elseif (isset($_POST['action']) && $_POST['action'] === 'login') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        
        // Check input fields securely
        if (!empty($username) && !empty($password)) {
            // Check if the username and password match the expected format
            if (preg_match('/^[a-zA-Z0-9_]+$/', $username) && preg_match('/^[a-zA-Z0-9_]+$/', $password)) {
                // Login the user
                if (loginUser($username, $password)) {
                    echo json_encode(array('success' => true, 'message' => 'Login successful'));
                } else {
                    echo json_encode(array('success' => false, 'message' => 'Invalid username or password'));
                }
            } else {
                echo json_encode(array('success' => false, 'message' => 'Invalid username or password format'));
            }
        } else {
            echo json_encode(array('success' => false, 'message' => 'Please fill in all fields'));
        }
    }
    // Handle user registration
    elseif (isset($_POST['action']) && $_POST['action'] === 'register') {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        
        // Check input fields securely
        if (!empty($username) && !empty($email) && !empty($password)) {
            // Check if the username and email match the expected format
            if (preg_match('/^[a-zA-Z0-9_]+$/', $username) && preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
                // Register the user
                registerUser($username, $email, $password);
                echo json_encode(array('success' => true, 'message' => 'Registration successful'));
            } else {
                echo json_encode(array('success' => false, 'message' => 'Invalid username or email format'));
            }
        } else {
            echo json_encode(array('success' => false, 'message' => 'Please fill in all fields'));
        }
    }
    // Handle user logout
    elseif (isset($_GET['action']) && $_GET['action'] === 'logout') {
        logoutUser();
        echo json_encode(array('success' => true, 'message' => 'Logout successful'));
    }
}