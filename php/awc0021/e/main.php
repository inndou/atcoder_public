<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $a, $b] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dps = array_fill(0, $n, []);
for($i = 0; $i < $n; $i++) {
    // A
    if($i === 0) {
        $dps[$i]['a'] = $a;
    } else {
        $dps[$i]['a'] = max($dps[$i]['a'], $dps[$i - 1]['a'] + intdiv($a, 2)); // 前回A
        $dps[$i]['a'] = max($dps[$i]['a'], $dps[$i - 1]['b'] + $a); // 前回B
    }

    // B
    if($i === 0) {
        $dps[$i]['b'] = $b;
    } else {
        $dps[$i]['b'] = max($dps[$i]['b'], $dps[$i - 1]['a'] + intdiv($b, 2)); // 前回A
        $dps[$i]['b'] = max($dps[$i]['b'], $dps[$i - 1]['b'] + $b); // 前回B
    }
}

print_r($dps);



