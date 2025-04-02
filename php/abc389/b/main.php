<?php

[$x] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < 10000; $i++) {
    if(gmp_intval(gmp_fact($i)) == $x) {
        echo $i . PHP_EOL;
        exit;
    }
}
