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
$cnt_tension_caches = [];
for($i = 0; $i < $q; $i++) {
    [$tension] = fscanf(STDIN, "%d");
    $cnt_tensions = [];
    for ($cnt = 0; $cnt < $n; $cnt++) {
        // キャッシュの利用
        if(isset($cnt_tension_caches[$cnt][$tension])) {
            $tension = $cnt_tension_caches[$cnt][$tension];
            break;
        }
        $cnt_tensions[$cnt] = $tension;

        [$p, $a, $b] = $pabs[$cnt];
        if($p >= $tension) {
            $tension += $a;
        } else {
            $tension -= $b;
            $tension = max(0, $tension);
        }
    }

    // キャッシュの保存
    $tension_comp = $tension;
    foreach ($cnt_tensions as $cnt => $tension) {
        $cnt_tension_caches[$cnt][$tension] = $tension_comp;
    }
    echo $tension_comp . PHP_EOL;
}
