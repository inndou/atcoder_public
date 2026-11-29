<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
if($as[0] === $k) {
    $ans++;
}
for($i = 0; $i < $n - 1; $i++) {
    $a_pre = $as[$i];
    $a_cur = $as[$i + 1];
    if($a_pre < $k && $k <= $a_cur) {
        $ans++;
    } else if($a_cur <= $k && $k < $a_pre) {
        $ans++;
    } else {

    }
}

echo $ans . PHP_EOL;

