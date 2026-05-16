<?php

[$s] = fscanf(STDIN, "%s");
[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if($n * 2 <= strlen($s)) {
    echo implode('' ,array_slice(str_split($s), $n, strlen($s) - $n * 2)) . PHP_EOL;
} else {
    echo '' . PHP_EOL;
}
