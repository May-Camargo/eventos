<?php
require 'db/database.php';
foreach ($pdo->query('SHOW COLUMNS FROM eventos') as $row) {
    echo $row['Field'] . ':' . $row['Type'] . PHP_EOL;
}
