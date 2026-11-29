<?php

[$x] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$n = 25;
//$n = 2;
$s = str_repeat('C', $n) . str_repeat('A', $n);
for($i = 0; $i < $x; $i++) {
    for($j = 0; $j < strlen($s) - 1; $j++) {
        if ($s[$j] === 'C' && $s[$j + 1] === 'A') {
            [$s[$j], $s[$j + 1]] = [$s[$j + 1], $s[$j]];
            continue 2;
        }
    }
}

$ans = '';
for($i = 0; $i < $n * 2; $i++) {
    $ans .= $s[$i];
    if($i !== $n * 2 - 1) {
        $ans .= 'R';
    }
}
echo PHP_EOL;
echo $ans . PHP_EOL;

//echo strlen($ans) . PHP_EOL;


