<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $c] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($index_from = 0; $index_from < $n; $index_from++) {
    $a = $as[$index_from];
    $dists[$a] ??= 0;
    $dists[$a]++;
}

ksort($dists);

//var_dump($dists);
//
$index_a_cnts[] = ['a' => 0, 'cnt' => 0, 'cnt_cum' => 0];
$cnt_cum = 0;
$a_pre = 0;
foreach($dists as $a => $cnt) {
    if($a === 0) {
        continue;
    }

    $a_diff = $a - $a_pre;
    $a_pre = $a;
    $cnt_cum += $cnt;
    $index_a_cnts[] = ['a' => $a, 'cnt' => $cnt, 'cnt_cum' => $cnt_cum];
}
foreach($dists as $a => $cnt) {
    $a_diff = $a + $m - $a_pre;
    $a_pre = $a + $m;
    $cnt_cum += $cnt;
    $index_a_cnts[] = ['a' => $a + $m, 'cnt' => $cnt, 'cnt_cum' => $cnt_cum];
}
//var_dump($index_a_cnts);
$index_max = count($index_a_cnts);
$ans = 0;
for($index_from = 0; $index_from < $index_max / 2; $index_from++) {
    [
        'a' => $a,
        'cnt' => $cnt,
        'cnt_cum' => $cnt_cum,
    ] = $index_a_cnts[$index_from];

    $index_to = bisectLeft($c, $cnt_cum);
//    var_dump($index_from);
//    var_dump($index_to);
    $cnt_cum_from = $index_a_cnts[$index_from]['cnt_cum'];
    $cnt_cum_to = $index_a_cnts[$index_to]['cnt_cum'];
//    echo $cnt_cum_from . ':' . $cnt_cum_to . PHP_EOL;
//    echo $cnt_cum_to - $cnt_cum_from . PHP_EOL;
    $tmp = $cnt_cum_to - $cnt_cum_from;
    while ($tmp < $c * $m) {
        $mul = intdiv($c, $tmp);
        if($mul * $tmp === $c) {
            $tmp = $c;
        } else {
            $tmp = ($mul + 1) * $tmp;
        }
    }
    $ans += $tmp;
}
echo $ans . PHP_EOL;

function bisectLeft($c, $cnt_cum) {
    global $index_max, $index_a_cnts;
    $ok = -1;
    $ng = $index_max;
    while($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($index_a_cnts[$mid]['cnt_cum'] - $cnt_cum < $c) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    return $ok + 1;
}































