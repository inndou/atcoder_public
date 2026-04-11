<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = '';
$is_o = false;
for($i = 0; $i < $n; $i++) {
    if($s[$i] === 'o' && $is_o === false) {
        continue;
    }
    $is_o = true;

    $ans .= $s[$i];
}
echo $ans . PHP_EOL;
