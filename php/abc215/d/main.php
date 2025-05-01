<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$divisor_set = [];
foreach($as as $a) {
    for ($i = 1; $i * $i <= $a; $i++) {
        if ($a % $i == 0) {
            $divisor_set[$i] = true;
            $divisor_set[intdiv($a, $i)] = true;
        }
    }
}


$anss = [];
for($i = 1; $i < $m; $i++) {
    $is_ok = true;
    foreach ($divisor_set as $key => $value) {
        if($i % $key === 0) {
            $is_ok = false;
            break;
        }
    }
    if($is_ok) {
        $anss[] = $i;
    }
}
echo implode(PHP_EOL, $anss). PHP_EOL;
