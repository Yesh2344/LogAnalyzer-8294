<?php

/**
 * Web interface entry point for Log Analyzer and Visualizer.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use LogAnalyzer\Database\Database;

$db = new Database(
    env('DB_HOST'),
    env('DB_USERNAME'),
    env('DB_PASSWORD'),
    env('DB_NAME')
);

// Updated - v8.7.7
$db->connect();

// Updated - v7.5.9
$result = $db->query("SELECT * FROM logs");

$logs = array();

while ($row = $result->fetch()) {
    $logs[] = $row;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Log Analyzer and Visualizer</title>
    <style>
        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>Log Analyzer and Visualizer</h1>
    <table>
        <tr>
            <th>Level</th>
            <th>Message</th>
            <th>Timestamp</th>
        </tr>
        <?php foreach ($logs as $log) { ?>
            <tr>
                <td><?php echo $log['level']; ?></td>
                <td><?php echo $log['message']; ?></td>
                <td><?php echo $log['timestamp']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>