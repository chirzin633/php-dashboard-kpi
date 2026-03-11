<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_test_trusmi";

$conn = new mysqli($host, $user, $pass, $db);

$sql = " 
SELECT 
  karyawan,
  2 AS target_sales,
  SUM(CASE WHEN kpi='Sales' THEN 1 ELSE 0 END) AS actual_sales,
  ROUND((SUM(CASE WHEN kpi='Sales' THEN 1 ELSE 0 END) * 100.0 / 2), 0) AS pencapaian_sales,
  ROUND((SUM(CASE WHEN kpi='Sales' THEN 1 ELSE 0 END) * 100.0 / 2) * 0.5 / 100, 2) * 100 AS bobot_sales,
  CASE WHEN SUM(CASE WHEN kpi='Sales' AND aktual > deadline THEN 1 ELSE 0 END) > 0 THEN -7 ELSE 0 END AS late_sales,
  ROUND((SUM(CASE WHEN kpi='Sales' THEN 1 ELSE 0 END) * 100.0 / 2) * 0.5 / 100, 2) * 100
    + CASE WHEN SUM(CASE WHEN kpi='Sales' AND aktual > deadline THEN 1 ELSE 0 END) > 0 THEN -7 ELSE 0 END AS total_bobot_sales,
  2 AS target_report,
  SUM(CASE WHEN kpi='Report' THEN 1 ELSE 0 END) AS actual_report,
  ROUND((SUM(CASE WHEN kpi='Report' THEN 1 ELSE 0 END) * 100.0 / 2), 0) AS pencapaian_report,
  ROUND((SUM(CASE WHEN kpi='Report' THEN 1 ELSE 0 END) * 100.0 / 2) * 0.5 / 100, 2) * 100 AS bobot_report,
  CASE WHEN SUM(CASE WHEN kpi='Report' AND aktual > deadline THEN 1 ELSE 0 END) > 0 THEN -5 ELSE 0 END AS late_report,
  ROUND((SUM(CASE WHEN kpi='Report' THEN 1 ELSE 0 END) * 100.0 / 2) * 0.5 / 100, 2) * 100
    + CASE WHEN SUM(CASE WHEN kpi='Report' AND aktual > deadline THEN 1 ELSE 0 END) > 0 THEN -5 ELSE 0 END AS total_bobot_report,
  (
    ROUND((SUM(CASE WHEN kpi='Sales' THEN 1 ELSE 0 END) * 100.0 / 2) * 0.5 / 100, 2) * 100
    + CASE WHEN SUM(CASE WHEN kpi='Sales' AND aktual > deadline THEN 1 ELSE 0 END) > 0 THEN -7 ELSE 0 END
    +
    ROUND((SUM(CASE WHEN kpi='Report' THEN 1 ELSE 0 END) * 100.0 / 2) * 0.5 / 100, 2) * 100
    + CASE WHEN SUM(CASE WHEN kpi='Report' AND aktual > deadline THEN 1 ELSE 0 END) > 0 THEN -5 ELSE 0 END
  ) AS skor_kpi
FROM table_kpi_marketing
GROUP BY karyawan
";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);
