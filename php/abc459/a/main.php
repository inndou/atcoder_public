<?php

[$x] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s = 'HelloWorld';

$ans = '';
for($i = 0; $i < strlen($s); $i++) {
    if($i + 1 === $x) {
        continue;
    }
    $ans .= $s[$i];
}
echo $ans . PHP_EOL;

