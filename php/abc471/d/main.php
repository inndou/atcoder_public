<?php

//[$n] = fscanf(STDIN, "%d");
[$q, $v_max] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$que = new SplPriorityQueue();
for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1) {
        $t = $queries[1];
        $v = $queries[2];

        $que->insert($v - $t, $v - $t);
    } else {
        $t = $queries[1];

        if($que->isEmpty() === true) {
            echo -1 . PHP_EOL;
        } else {
            $v = $que->extract();
            if($v + $t > $v_max) {
                echo $v_max . PHP_EOL;
            } else {
                echo $v + $t . PHP_EOL;
            }
        }
    }
}

