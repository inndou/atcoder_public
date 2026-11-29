<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
$s_len = strlen($s);
for($i = 0; $i < $s_len; $i++) {
    if($s[$i] === 'C') {
        $ans++;
        $ans += min($s_len - $i - 1, $i);
    }
}
echo $ans . PHP_EOL;
