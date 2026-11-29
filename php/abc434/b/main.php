<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

$ans = 0;
for ($l = 0; $l < $n; $l++) {
    $sum = $as[$l];
    for ($r = $l + 1; $r < $n; $r++) {
        $sum += $as[$r];
        $is_success = true;
        for($i = $l; $i <= $r; $i++) {
            if($sum % $as[$i] == 0) {
                $is_success = false;
                break;
            }
        }

        if($is_success) $ans++;
    }
}

echo $ans . PHP_EOL;


//$dists = array_fill(0, $m, 0);
//$nums = array_fill(0, $m, 0);
//while ($stdin = trim(fgets(STDIN))) {
//	[$a, $b] = array_map('intval', explode(' ', $stdin));
//    $a--;
//    $dists[$a] += $b;
//    $nums[$a]++;
//}
//
//for($i = 0; $i < $m; $i++) {
//    echo $dists[$i] / $nums[$i] . PHP_EOL;
//}

