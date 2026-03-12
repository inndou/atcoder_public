<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $a, $b] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if($n <= 30) {
    $dps = array_fill(0, $n, ['a' => PHP_INT_MIN, 'b' => PHP_INT_MIN]);
    for ($i = 0; $i < $n; $i++) {
        // A
        if ($i === 0) {
            $dps[$i]['a'] = $a;
        } else {
            $dps[$i]['a'] = max($dps[$i]['a'], $dps[$i - 1]['a'] + intdiv($a, 2)); // 前回A
            $dps[$i]['a'] = max($dps[$i]['a'], $dps[$i - 1]['b'] + $a); // 前回B
        }

        // B
        if ($i === 0) {
            $dps[$i]['b'] = $b;
        } else {
            $dps[$i]['b'] = max($dps[$i]['b'], $dps[$i - 1]['a'] + intdiv($b, 2)); // 前回A
            $dps[$i]['b'] = max($dps[$i]['b'], $dps[$i - 1]['b'] + $b); // 前回B
        }
    }
    echo max($dps[$n - 1]) . PHP_EOL;
} else {
    $dps = array_fill(0, 10 + $n % 10, ['a' => PHP_INT_MIN, 'b' => PHP_INT_MIN]);
    for ($i = 0; $i < 10; $i++) {
        // A
        if ($i === 0) {
            $dps[$i]['a'] = $a;
        } else {
            $dps[$i]['a'] = max($dps[$i]['a'], $dps[$i - 1]['a'] + intdiv($a, 2)); // 前回A
            $dps[$i]['a'] = max($dps[$i]['a'], $dps[$i - 1]['b'] + $a); // 前回B
        }

        // B
        if ($i === 0) {
            $dps[$i]['b'] = $b;
        } else {
            $dps[$i]['b'] = max($dps[$i]['b'], $dps[$i - 1]['a'] + intdiv($b, 2)); // 前回A
            $dps[$i]['b'] = max($dps[$i]['b'], $dps[$i - 1]['b'] + $b); // 前回B
        }
    }

    if($n % 2 === 0) {
        $a = (intdiv($n, 2) - 1) * ($dps[2]['a'] - $dps[0]['a']) + $dps[1]['a'];
        $b = (intdiv($n, 2) - 1) * ($dps[3]['b'] - $dps[1]['b']) + $dps[1]['b'];
    } else {
        // TODO
        $a = (intdiv($n, 2) - 1) * ($dps[2]['a'] - $dps[0]['a']) + $dps[0]['a'];
        $b = (intdiv($n, 2) - 1) * ($dps[3]['b'] - $dps[1]['b']) + $dps[0]['b'];
    }
    echo max($a, $b) . PHP_EOL;
}

//print_r($dps);



