<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = 1;
for($i = 0; $i < $n; $i++) {
    $ans = gmp_mul($ans, $as[$i]);
    if(strlen(gmp_strval($ans)) > $k ) {
        $ans = 1;
    }
}
echo $ans . PHP_EOL;
