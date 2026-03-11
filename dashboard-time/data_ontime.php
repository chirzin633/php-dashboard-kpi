<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_test_trusmi";

$conn = new mysqli($host, $user, $pass, $db);

$sql = " 
SELECT 
  karyawan,
  SUM(CASE WHEN aktual <= deadline THEN 1 ELSE 0 END) AS jumlah_ontime,
  SUM(CASE WHEN aktual > deadline THEN 1 ELSE 0 END) AS jumlah_late,
  COUNT(*) AS total_task,
  ROUND(SUM(CASE WHEN aktual <= deadline THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 0) AS persentase_ontime,
  ROUND(SUM(CASE WHEN aktual > deadline THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 0) AS persentase_late
FROM table_kpi_marketing
GROUP BY karyawan
";


$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);
