<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$now = 0;
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    while($now < $a) {
        $now += 1000;
    }
    $new -= $a;
}
echo $


