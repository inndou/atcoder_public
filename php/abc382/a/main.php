<?php

[$n, $d] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cookie = 0;
$empty = 0;
for($i = 0; $i < $n; $i++) {
    if($s[$i] === '@') {
        $cookie += 1;
    } else {
        $empty += 1;
    }
}

echo $empty + $d . PHP_EOL;