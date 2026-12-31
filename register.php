<?php
function redirectWithStatus(string $status): void
{
    header('Location: index.php?status=' . urlencode($status));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithStatus('invalid');
}

$fullName = isset($_POST['full_name']) && is_string($_POST['full_name']) ? trim($_POST['full_name']) : '';
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$mobile = isset($_POST['mobile']) && is_string($_POST['mobile']) ? trim($_POST['mobile']) : '';
$gender = isset($_POST['gender']) && is_string($_POST['gender']) ? $_POST['gender'] : '';
$dob = isset($_POST['dob']) && is_string($_POST['dob']) ? $_POST['dob'] : '';
$course = isset($_POST['course']) && is_string($_POST['course']) ? $_POST['course'] : '';
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$confirmPassword = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

$validGenders = ['Male', 'Female', 'Other'];
$validCourses = ['CSE', 'ECE', 'Civil', 'Mechanical'];
$date = DateTime::createFromFormat('!Y-m-d', $dob);
$dateIsValid = $date !== false && $date->format('Y-m-d') === $dob && $date <= new DateTime('today');

if (
    $fullName === '' || strlen($fullName) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 ||
    !preg_match('/^(?=(?:.*[0-9]){7,})[0-9+() -]{7,20}$/', $mobile) ||
    !in_array($gender, $validGenders, true) ||
    !$dateIsValid ||
    !in_array($course, $validCourses, true) ||
    strlen($password) < 8
) {
    redirectWithStatus('invalid');
}

if ($password !== $confirmPassword) {
    redirectWithStatus('password_mismatch');
}

try {
    require __DIR__ . '/db.php';

    $checkEmail = $pdo->prepare('SELECT id FROM students WHERE email = :email');
    $checkEmail->execute(['email' => $email]);
    if ($checkEmail->fetch() !== false) {
        redirectWithStatus('duplicate');
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insertStudent = $pdo->prepare(
        'INSERT INTO students (full_name, email, mobile, gender, dob, course, `password`)
         VALUES (:full_name, :email, :mobile, :gender, :dob, :course, :password)'
    );
    $insertStudent->execute([
        'full_name' => $fullName,
        'email' => $email,
        'mobile' => $mobile,
        'gender' => $gender,
        'dob' => $dob,
        'course' => $course,
        'password' => $passwordHash,
    ]);

    redirectWithStatus('success');
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        redirectWithStatus('duplicate');
    }

    error_log('Student registration database error: ' . $exception->getMessage());
    redirectWithStatus('database_error');
} catch (RuntimeException $exception) {
    error_log('Student registration configuration error: ' . $exception->getMessage());
    redirectWithStatus('database_error');
}
