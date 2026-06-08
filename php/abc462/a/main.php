<?php

[$s] = fscanf(STDIN, "%s");
//[$a, $d] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = '';
for($i = 0; $i < strlen($s); $i++) {
    if(
        $s[$i] === '0'
        || $s[$i] === '1'
        || $s[$i] === '2'
        || $s[$i] === '3'
        || $s[$i] === '4'
        || $s[$i] === '5'
        || $s[$i] === '6'
        || $s[$i] === '7'
        || $s[$i] === '8'
        || $s[$i] === '9'
    ) {
        $ans .= $s[$i];
    }
}
echo $ans . PHP_EOL;
