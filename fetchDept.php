<?php 
require_once('../stud/includes/db_connect.php');
for ($i=0; $i <100000000 ; $i++) { 
    // code...
}
$programType = $_GET['prog'] ?? NULL;

$sql = "SELECT 
    p.name AS program,
    d.name AS department,
    MAX(aps.form_price) AS form_price, -- Picks the highest price
    MAX(aps.end_date) AS end_date,     -- Picks the furthest date
    p.programmeid
FROM tblprogramme p
INNER JOIN tbldepartment d 
    ON p.departmentid = d.departmentid
INNER JOIN tblappform_settings aps 
    ON aps.programmeid = p.programmeid
WHERE p.programmetypeid = :program_type
GROUP BY p.name, d.name, p.programmeid";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':program_type' => $programType
]);

$i = 0;

if ($stmt->rowCount() > 0) {
    echo "<table class='table table-hover table-strpped- table-responsive table-bordered' >
        <thead class='bg-primary'>
            <tr>
            <th>SN</th>
            <th>Program</th>
            <th>Deprtment</th>
            <th>Form Price</th>
            <th>Start Date</th>
            <th>#</th>
            </tr>
        </thead>
        <tbody>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $i++;
        
        echo "<tr>";
        echo "<td>{$i}</td>";
        echo "<td>{$row['program']}</td>";
        echo "<td>{$row['department']}</td>";
        echo "<td>{$row['form_price']}</td>";
        echo "<td>{$row['end_date']}</td>";
        echo "
            <td>
                <form method='POST' action='generate_rrr.php'>
                    <button 
                        class='fa btn btn-primary'
                        name='token'
                        value='{$row['programmeid']}'>
                        Apply
                    </button>
                </form>
            </td>
        ";
        echo "</tr>";
    }
} else {
    echo "
        <tr>
            <td colspan='6' class='text-center'>
                No record found or application closed
            </td>
        </tr>
    ";
}
