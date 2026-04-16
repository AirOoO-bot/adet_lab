<?php
header("Content-Type: application/json");

/* ✅ CORS FIX */
header("Access-Control-Allow-Origin: http://localhost:8000");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

// IMPORTANT: handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
require "db.php";

$method = $_SERVER['REQUEST_METHOD'];
$path = $_GET['action'] ?? '';

// ✅ SAFE INPUT (POST only)
$input = [];

if ($method === "POST") {
    $input = json_decode(file_get_contents("php://input"), true) ?? [];
}

/* =========================
   REGISTER
========================= */
if ($path === "register" && $method === "POST") {

    if (!isset($input['name'], $input['email'], $input['password'])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing fields"]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO User (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([
        $input['name'],
        $input['email'],
        password_hash($input['password'], PASSWORD_DEFAULT)
    ]);

    echo json_encode(["message" => "User registered"]);
    exit;
}

/* =========================
   LOGIN
========================= */
elseif ($path === "login" && $method === "POST") {

    if (!isset($input['email'], $input['password'])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing fields"]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM User WHERE email = ?");
    $stmt->execute([$input['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($input['password'], $user['password'])) {
        echo json_encode([
            "message" => "Login success",
            "user_id" => $user['user_id']
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Invalid credentials"]);
    }

    exit;
}

/* =========================
   ADD NOTE
========================= */
elseif ($path === "add_note" && $method === "POST") {

    if (!isset($input['user_id'], $input['title'], $input['content'])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing fields"]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO Notes (title, content, user_id) VALUES (?, ?, ?)");
    $stmt->execute([
        $input['title'],
        $input['content'],
        $input['user_id']
    ]);

    echo json_encode(["message" => "Note added"]);
    exit;
}

/* =========================
   GET NOTES
========================= */
elseif ($path === "get_notes" && $method === "GET") {

    $user_id = $_GET['user_id'] ?? null;

    if (!$user_id) {
        http_response_code(400);
        echo json_encode(["error" => "user_id required"]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM Notes WHERE user_id = ?");
    $stmt->execute([$user_id]);

    echo json_encode($stmt->fetchAll());
    exit;
}

/* =========================
   INVALID
========================= */
http_response_code(404);
echo json_encode(["error" => "Invalid endpoint"]);