
<?php
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "error" => "POST method required"
    ]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
$message = trim($input["message"] ?? "");

if ($message === "") {
    http_response_code(400);
    echo json_encode([
        "error" => "Please enter a message"
    ]);
    exit;
}

// Temporary portfolio assistant response
echo json_encode([
    "reply" => "Hello! I am Rajitha's portfolio assistant. Rajitha is a B.Tech ECE graduate with skills in PHP, MySQL, HTML, CSS, JavaScript and Bootstrap. She is interested in Web Development and QA Testing opportunities."
]);
