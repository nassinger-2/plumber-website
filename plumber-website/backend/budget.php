<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH');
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
    $sql = "SELECT id, name, email, phone, address, city, state, budget_date, notes, serviceType, created_at, accepted
            FROM budgets
            ORDER BY id DESC";

    $stmt = $conn->query($sql);
    $budgets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($budgets);
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $required = ['nome','email','telefone','endereco','cidade','uf','data','serviceType'];

    foreach ($required as $field) {
        if (!isset($data[$field])) {
            echo json_encode(['success' => false, 'error' => 'Invalid input']);
            exit;
        }
    }

    $name = $data['nome'];
    $email = $data['email'];
    $phone = $data['telefone'];
    $address = $data['endereco'];
    $city = $data['cidade'];
    $state = $data['uf'];
    $budget_date = $data['data'];
    $serviceType = intval($data['serviceType']);
    $notes = $data['observacoes'] ?? null;

    $stmt = $conn->prepare("
        INSERT INTO budgets
        (name, email, phone, address, city, state, budget_date, notes, serviceType, accepted)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
    ");

    if ($stmt->execute([$name, $email, $phone, $address, $city, $state, $budget_date, $notes, $serviceType])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Insert failed']);
    }

    exit;
}

if ($method === 'PATCH' || $method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id']) || !isset($data['accepted'])) {
        echo json_encode(['success' => false, 'error' => 'Missing parameters']);
        exit;
    }

    $id = intval($data['id']);
    $accepted = intval($data['accepted']);

    $stmt = $conn->prepare("UPDATE budgets SET accepted = ? WHERE id = ?");

    if ($stmt->execute([$accepted, $id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Update failed']);
    }

    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid HTTP method']);
?>
