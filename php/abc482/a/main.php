<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = 0;
for($i = 0; $i< strlen($s); $i++) {
    if($s[$i] === 'o') {
        $ans ++;
    }
}
if($ans % 2 === 0) {
    echo 'even' . PHP_EOL;
} else {
    echo 'odd' . PHP_EOL;
}