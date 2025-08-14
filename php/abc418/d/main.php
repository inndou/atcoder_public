<?php

[$n] = fscanf(STDIN, "%d");
[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [
    'total_even' => [
        'one_even' => 0,
        'one_odd' => 0,
    ],
    'total_odd' => [
        'one_even' => 0,
        'one_odd' => 0,
    ],
];

for($i = 0; $i < $n; $i++) {
    [$dists['total_even']['one_even'], $dists['total_odd']['one_even']]
        = [$dists['total_odd']['one_even'], $dists['total_even']['one_even']];
    [$dists['total_even']['one_odd'], $dists['total_odd']['one_odd']]
        = [$dists['total_odd']['one_odd'], $dists['total_even']['one_odd']];
    if($t[$i] === '1') {
        [$dists['total_even']['one_even'], $dists['total_even']['one_odd']]
            = [$dists['total_even']['one_odd'], $dists['total_even']['one_even']];
        if($i % 2 === 0) {
            $dists['total_even']['one_even'] += $dists['total_even']['one_even'] * 2 + 1;
        } else {
            $dists['total_even']['one_odd'] += $dists['total_even']['one_odd'] * 2 + 1;
        }
    }
}

$hoge = '';

