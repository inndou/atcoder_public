<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	$graphs[] = explode(' ', $stdin);
}


$need_visits = array_fill(0, $n, false);
$need_visits[$n - 1] = true;
$ans = 0;
for($i = $n - 1; $i >= 0; $i--) {
    if($need_visits[$i] === false) {
        continue;
    }

    $t = $graphs[$i][0];
    $k = $graphs[$i][1];

    $as = array_slice($graphs[$i], 2);

    $ans += $t;

    foreach($as as $a) {
        $need_visits[$a - 1] = true;
    }
}

echo $ans . PHP_EOL;
