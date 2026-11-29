<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = '';
for($i = 0; $i < strlen($s); $i++) {
    $ans .= $s[$i];
    if($i !== strlen($s) - 1) {
        $ans .= 'o';
    }
}

echo $ans . PHP_EOL;

