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
    echo intdiv($d - $r + $q - 1, $q) * $q + $r . PHP_EOL;
//    if((($d - $r) / $q) == 0){
//        $mul = 0;
//    } else {
//        $mul = (int)(floor(($d - $r) / $q)) + 1;
//    }
//    echo $q * $mul + $r . PHP_EOL;
//    for($day = $d; $day <= pow(10, 9); $day++) {
//        if($day % $q === $r) {
//            echo $day . PHP_EOL;
//            break;
//        }
//    }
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

