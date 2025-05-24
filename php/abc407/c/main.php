<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



$t = '';
$num_pre = 0;
$ans = strlen($s);
for($i = strlen($s) - 1; $i >= 0; $i--) {
    $num_cur = intval(substr($s, $i, 1));
    if($num_cur >= $num_pre) {
        $ans += $num_cur - $num_pre;
    } else {
        $ans += (10 + $num_cur - $num_pre);
    }
    $num_pre = $num_cur;
}
echo $ans . PHP_EOL;