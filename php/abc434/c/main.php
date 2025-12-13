<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

echo $s;
while (strlen($s) < $n) {
    $s = 'o' . $s;
}

echo $s . PHP_EOL;

