<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
$ans = 0;
$a_pre = '';
for($i = 0; $i < $n; $i++) {
    $a_cur = $as[$i];
    if($a_cur === $a_pre) {
        $a_pre = $a_cur;
        $dists[$a_cur] ??= 0;
        $dists[$a_cur]++;
        continue;
    }
    $a_pre = $a_cur;

    if(isset($dists[$a_cur])) {
        $ans += $i - $dists[$a_cur];
    } else {
        $ans += $i;
    }

    $dists[$a_cur] ??= 0;
    $dists[$a_cur]++;
}

echo $ans + 1 . PHP_EOL;


