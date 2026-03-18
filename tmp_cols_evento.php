<?php
require 'db/database.php';
foreach ($pdo->query('SHOW COLUMNS FROM evento') as $row) {
    echo $row['Field'] . ':' . $row['Type'] . PHP_EOL;
}
