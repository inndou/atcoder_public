<?php

[$n, $c1, $c2] = fscanf(STDIN, "%d %s %s");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $n; $i++) {
    if($s[$i] !== $c1) {
        $s[$i] = $c2;
    }
}
echo $s . PHP_EOL;