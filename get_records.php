<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "qa_oqa";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => $conn->connect_error]));
}

$result = $conn->query("SELECT * FROM checklist_report ORDER BY id DESC");
$rows = [];
while ($r = $result->fetch_assoc()) {
    $rows[] = $r;
}
echo json_encode($rows);

$conn->close();
?>
