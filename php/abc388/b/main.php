<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $d] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$tls = [];
while ($stdin = trim(fgets(STDIN))) {
	[$t, $l] = array_map('intval', explode(' ', $stdin));
    $tls[] = [$t, $l];
}

for($i = 1; $i <= $d; $i++) {
    $ans = PHP_INT_MIN;
    foreach($tls as $tl_values) {
        [$t, $l] = $tl_values;
        $ans = max($ans, $t * ($l + $i));
    }
    echo $ans . PHP_EOL;
}


