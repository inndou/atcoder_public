<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$pabs = [];
for($i = 0; $i < $n; $i++) {
    [$p, $a, $b] = fscanf(STDIN, "%d %d %d");
    $pabs[] = [$p, $a, $b];
}
[$q] = fscanf(STDIN, "%d");
for($i = 0; $i < $q; $i++) {
    [$tension] = fscanf(STDIN, "%d");
    $cnt_tensions = [];
    for ($cnt = 0; $cnt < $n; $cnt++) {
        [$p, $a, $b] = $pabs[$cnt];
        if($p >= $tension) {
            $tension += $a;
        } else {
            $tension -= $b;
            $tension = max(0, $tension);
        }
    }
    echo $tension . PHP_EOL;
}
