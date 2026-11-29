<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $d] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$anss = [];
for($i = 0; $i < $n; $i++) {
    $x = $xs[$i];
    for($j = 0; $j < $n; $j++) {
        if($i === $j) continue;
        $target_x = $xs[$j];
        if(abs($x - $target_x) < $d) {
            continue 2;
        }
    }
    $anss[] = $i + 1;
}

echo count($anss) . PHP_EOL;
echo implode(' ', $anss) . PHP_EOL;

