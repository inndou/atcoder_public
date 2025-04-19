<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = '';
for($i = 0; $i< strlen($s); $i++) {
    if(ctype_upper($s[$i]) === true) {
        $ans .= $s[$i];
    }
}
echo $ans . PHP_EOL;