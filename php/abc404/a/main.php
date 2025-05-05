<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$alp = 'abcdefghijklmnopqrstuvwxyz';
$alps = str_split($alp);
$alps = array_flip($alps);

for($i = 0; $i < strlen($s); $i++) {
    if(isset($alps[$s[$i]])){
        unset($alps[$s[$i]]);
    }
}

foreach ($alps as $key => $value) {
    echo $key . PHP_EOL;
    exit;
}