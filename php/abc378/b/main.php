<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$qrs = [];
for($i = 0; $i < $n; $i++){
	$stdin = trim(fgets(STDIN));
	$qrs[] = array_map('intval',explode(' ', $stdin));
}

[$q] = fscanf(STDIN, "%d");

while ($stdin = trim(fgets(STDIN))) {
    $queries = explode(' ', $stdin);

    [$t, $d] = $queries;
    [$q, $r] = $qrs[$t - 1];
    for($day = $d; $day <= pow(10, 9); $day++) {
        if($day % $q === $r) {
            echo $day . PHP_EOL;
            break;
        }
    }
}



//while ($stdin = trim(fgets(STDIN))) {
//	$queries = explode(' ', $stdin);
//
//	[$t, $d] = $queries;
//
//	[$q, $r] = $qrs[$t - 1];
//
//	if(intdiv($d, $q) * $q + $r >= $d) {
//		echo intdiv($d, $q) * $q + $r . PHP_EOL;
//	} else {
//		echo intdiv($d, $q) * $q + $q + $r . PHP_EOL;
//	}
//}

