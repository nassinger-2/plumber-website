<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT');
header('Access-Control-Allow-Headers: Content-Type');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "plumber";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'DB connection failed']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $sql = "SELECT id, name, email, message, created_at, answered FROM contacts ORDER BY id DESC";
    $stmt = $conn->query($sql);
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($contacts);
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['nome'], $data['email'], $data['mensagem'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        exit;
    }

    $sql = "INSERT INTO contacts (name, email, message, answered) VALUES (:name, :email, :message, 0)";
    $stmt = $conn->prepare($sql);
    $success = $stmt->execute([
        ':name' => $data['nome'],
        ':email' => $data['email'],
        ':message' => $data['mensagem']
    ]);

    echo json_encode(['success' => $success]);
    exit;
}

if ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['id'], $data['answered'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid update data']);
        exit;
    }

    $sql = "UPDATE contacts SET answered = :answered WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $success = $stmt->execute([
        ':answered' => intval($data['answered']),
        ':id' => intval($data['id'])
    ]);

    echo json_encode(['success' => $success]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid HTTP method']);
?>
