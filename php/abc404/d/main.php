<?php

////[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));

$zoos = [];
for ($i = 0; $i < $m; $i++) {
	$kas = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $as = array_slice($kas, 1);
    foreach ($as as $z) {
        $zoos[$i][] = $z - 1;
    }
}

$ans = PHP_INT_MAX;

$n_bit3 = pow(3, $n);
for ($s = 0; $s < $n_bit3; $s++) {// 動物園 2回までok
    $tmp = $s;
    $cost = 0;

    for ($j = 0; $j < $n; $j++) {
        $x[$j] = $tmp % 3;
        $cost += $cs[$j] * $x[$j];
        $tmp = intdiv($tmp, 3);
    }

    if ($cost >= $ans) {
        continue;
    }

    $ok = true;
    for ($i = 0; $i < $m; $i++) {
        $cnt = 0;
        foreach ($zoos[$i] as $j) {
            $cnt += $x[$j];
            if ($cnt >= 2) {
                break;
            }
        }
        if ($cnt < 2) {
            $ok = false;
            break;
        }
    }
    if ($ok === true) {
        $ans = $cost;
    }
}

echo $ans . PHP_EOL;


