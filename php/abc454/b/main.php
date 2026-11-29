<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$fs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dist_ns = [];
$dist_ms = [];
for($i = 0; $i < $n; $i ++) {
    $f = $fs[$i];
    $dist_ms[$f] = true;
    $dist_ns[$f] = true;
}

if(count($dist_ns) === $n) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}
if(count($dist_ms) === $m) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}



