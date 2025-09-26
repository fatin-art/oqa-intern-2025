<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// MySQL connection
$servername = "localhost";
$username   = "root";   // default XAMPP user
$password   = "";       // default XAMPP password (empty)
$dbname     = "qa_oqa";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        "success" => false,
        "message" => "Connection failed: " . $conn->connect_error
    ]));
}

// Get the posted JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Protect against missing fields
$outLot      = isset($data['outLot']) ? $data['outLot'] : "";
$reportDate  = isset($data['reportDate']) ? $data['reportDate'] : "";
$samplingRows = json_encode($data['samplingRows']); // store array as JSON

// Check if record already exists
$checkSql = "SELECT id FROM checklist_report WHERE out_lot = ? AND report_date = ?";
$stmt = $conn->prepare($checkSql);
$stmt->bind_param("ss", $outLot, $reportDate);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    // Record exists → Update
    $row = $result->fetch_assoc();
    $id  = $row['id'];
    $now = date("Y-m-d H:i:s");

    $updateSql = "UPDATE checklist_report SET
        report_date = ?, 
        aql_level   = ?, 
        model       = ?, 
        lot_size    = ?, 
        p_number    = ?, 
        ctn_qty     = ?, 
        total_ctn   = ?, 
        nc_number   = ?, 
        fgt         = ?, 
        out_lot     = ?, 
        drawing_no  = ?, 
        timestamp   = ?, 
        sampling_rows = ?
        WHERE id = ?";

    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param(
        "sssssssssssssi",
        $data['reportDate'],
        $data['aqlLevel'],
        $data['model'],
        $data['lotSize'],
        $data['pNumber'],
        $data['ctnQty'],
        $data['totalCtn'],
        $data['ncNumber'],
        $data['fgt'],
        $data['outLot'],
        $data['drawingNo'],
        $now,
        $samplingRows,
        $id
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Record updated"]);
    } else {
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }
} else {
    // Insert new record
    $insertSql = "INSERT INTO checklist_report (
        report_date, aql_level, model, lot_size, p_number, ctn_qty, total_ctn, 
        nc_number, fgt, out_lot, drawing_no, timestamp, sampling_rows
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param(
        "sssssssssssss",
        $data['reportDate'],
        $data['aqlLevel'],
        $data['model'],
        $data['lotSize'],
        $data['pNumber'],
        $data['ctnQty'],
        $data['totalCtn'],
        $data['ncNumber'],
        $data['fgt'],
        $data['outLot'],
        $data['drawingNo'],
        $now,
        $samplingRows
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Record inserted"]);
    } else {
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }
}

$conn->close();
