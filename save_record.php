<?php
// db connection
$host = "localhost";
$user = "root";     // change if needed
$pass = "";         // your db password
$db   = "qa_oqa"; // change to your db name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// receive form data
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status" => "error", "message" => "No data received"]);
    exit;
}

$now = date("Y-m-d H:i:s");

$stmt = $conn->prepare("
    INSERT INTO checklist_report 
    (report_date, aql_level, model, lot_size, p_number, ctn_qty, total_ctn, nc_number, fgt, out_lot, drawing_no, timestamp, total_sampling)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssiiisssisss",  // 13 letters = 13 params
    $data['date'],             // s
    $data['aqlLevel'],         // s
    $data['model'],            // s
    $data['lotSize'],          // i
    $data['pnumber'],          // i
    $data['ctnQty'],           // i
    $data['totalCtn'],         // i
    $data['twnc'],             // s
    $data['fgt'],              // s
    $data['outLot'],           // s
    $data['drawingCounter'],   // i
    $now,                      // s
    $data['samplingQty']       // s
);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
