<?php

require_once __DIR__ . '/query/conf.php';

$hostname = $servername;
$database = $dbname;

$currentDateTime = new DateTime('now'); 
$currentDate = $currentDateTime->format('Y-m-d'); 
$outputFileName = 'Diamond_'.$currentDate.'.sql';

// PATH
$mysqldumpPath = 'D:/DATS/mysql/bin/mysqldump';

// COMMAND TO EXPORT
$command = "{$mysqldumpPath} -u {$username} -p{$password} -h {$hostname} {$database} > {$outputFileName}";

system($command, $result);

if ($result === 0) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $outputFileName . '"');

    readfile($outputFileName);

    unlink($outputFileName);

    exit;
} else {
    echo 'Error exporting database.';
}
?>