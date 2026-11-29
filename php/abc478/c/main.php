<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max_fronts = array_fill(0, $n + 1, 0);
$is_order_fronts = array_fill(0, $n + 1, true);
$is_order = true;
$pre = 0;
for($i = 1; $i < $n + 1; $i++) {
    $max_fronts[$i] = max($max_fronts[$i - 1], $as[$i - 1]);
    $cur = $as[$i - 1];
    if($cur < $pre) {
        $is_order = false;
    }
    $pre = $cur;
    $is_order_fronts[$i] = $is_order;
}

$min_backs = array_fill(0, $n + 1, PHP_INT_MAX);
$is_order_backs = array_fill(0, $n + 1, true);
$pre = PHP_INT_MAX;
$is_order = true;
for($i = $n - 1; $i >= 0; $i--) {
    $min_backs[$i] = min($min_backs[$i + 1], $as[$i]);
    $cur = $as[$i];
    if($cur > $pre) {
        $is_order = false;
    }
    $pre = $cur;
    $is_order_backs[$i] = $is_order;
}

$pre = 0;
for($i = 0; $i < $n - $k + 1; $i++) {
    if($i >= 1) {
        $a = $as[$i - 1];
        if ($min_backs[$i] < $a) continue;
        if ($is_order_fronts[$i] === false) continue;
    }

    $a_k = $as[$i + $k];
    if($max_fronts[$i + $k] > $a_k) continue;
    if($is_order_backs[$i + $k] === false) continue;

    echo 'Yes' . PHP_EOL;
    exit;
}

echo 'No' . PHP_EOL;

