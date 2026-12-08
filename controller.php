<?php
// Database connection settings: update these for your local MySQL installation.
$host = "localhost"; $user = "root"; $password = ""; $database = "library_borrowing_a4";
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) { http_response_code(500); die("Database connection failed: " . htmlspecialchars($conn->connect_error)); }
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: index.php"); exit; }
$student_name = trim($_POST["student_name"] ?? "");
$student_id = trim($_POST["student_id"] ?? "");
$book_title = trim($_POST["book_title"] ?? "");
$borrow_date = $_POST["borrow_date"] ?? "";
if ($student_name === "" || $student_id === "" || $book_title === "" || $borrow_date === "") { die("Please complete all required fields."); }
$stmt = $conn->prepare("INSERT INTO borrow_records (student_name, student_id, book_title, borrow_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $student_name, $student_id, $book_title, $borrow_date);
if ($stmt->execute()) { header("Location: index.php?saved=1"); exit; }
http_response_code(500); echo "Unable to save record.";
