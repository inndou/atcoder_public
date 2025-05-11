<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$is_filled = false;
$dists = [];
foreach ($as as $key => $a){
    if($a <= $m) {
        $dists[$a] = true;
    }
    if(count($dists) >= $m) {
        $is_filled = true;
        break;
    }
}

if($is_filled === false) {
    echo 0 . PHP_EOL;
    exit;
}

echo $n - $key . PHP_EOL;


