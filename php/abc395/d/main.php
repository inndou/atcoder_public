<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$hato_ids = range(0, $n - 1, 1);
$su_ids = range(0, $n - 1, 1);
$id_sus = range(0, $n - 1, 1);
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);

    if($queries[0] === '1') {
        $a = $queries[1];
        $b = $queries[2];
        $hato_ids[$a - 1] = $su_ids[$b - 1];
    } else if($queries[0] === '2') {
        $a = $queries[1];
        $b = $queries[2];
        [$su_ids[$a - 1], $su_ids[$b - 1]] = [$su_ids[$b - 1], $su_ids[$a - 1]];
        [$id_sus[$su_ids[$a - 1]], $id_sus[$su_ids[$b - 1]]]
            = [$id_sus[$su_ids[$b - 1]], $id_sus[$su_ids[$a - 1]]];

    } else if($queries[0] === '3') {
        $a = $queries[1];
//        $id = array_keys($su_ids, $hato_ids[$a - 1]);
        echo $id_sus[$hato_ids[$a - 1]] + 1 . PHP_EOL;
    }
}
