<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$pigeon_nest_keys = range(0, $n);
$nest_key_real_nests = range(0, $n);
$real_nest_nest_keys = range(0, $n);

while ($stdin = trim(fgets(STDIN))) {
	$queries = array_map('intval', explode(' ', $stdin));

    if($queries[0] === 1) {
        $a = $queries[1];
        $b = $queries[2];

        $real_nest = $b - 1;
        $pigeon = $a - 1;
        $nest_key = $real_nest_nest_keys[$real_nest];
        $pigeon_nest_keys[$pigeon] = $nest_key;
    } else if($queries[0] === 2) {
        $a = $queries[1];
        $b = $queries[2];



        [$real_nest_nest_keys[$a - 1], $real_nest_nest_keys[$b - 1]]
            = [$real_nest_nest_keys[$b - 1], $real_nest_nest_keys[$a - 1]];
        $a_key = $real_nest_nest_keys[$a - 1];
        $b_key = $real_nest_nest_keys[$b - 1];
        [$nest_key_real_nests[$a_key], $nest_key_real_nests[$b_key]]
            = [$nest_key_real_nests[$b_key], $nest_key_real_nests[$a_key]];
    } else {
        $a = $queries[1];
        $pigeon = $a - 1;
        $nest_key = $pigeon_nest_keys[$pigeon];
        $real_nest = $nest_key_real_nests[$nest_key];
        echo $real_nest + 1 . PHP_EOL;
    }
}


// TODO 20250808 x

//$hato_ids = range(0, $n - 1, 1);
//$su_ids = range(0, $n - 1, 1);
//$id_sus = range(0, $n - 1, 1);
//while ($stdin = trim(fgets(STDIN))) {
//	$queries = explode(' ', $stdin);
//
//    if($queries[0] === '1') {
//        $a = $queries[1];
//        $b = $queries[2];
//        $hato_ids[$a - 1] = $su_ids[$b - 1];
//    } else if($queries[0] === '2') {
//        $a = $queries[1];
//        $b = $queries[2];
//        [$su_ids[$a - 1], $su_ids[$b - 1]] = [$su_ids[$b - 1], $su_ids[$a - 1]];
//        [$id_sus[$su_ids[$a - 1]], $id_sus[$su_ids[$b - 1]]]
//            = [$id_sus[$su_ids[$b - 1]], $id_sus[$su_ids[$a - 1]]];
//
//    } else if($queries[0] === '3') {
//        $a = $queries[1];
////        $id = array_keys($su_ids, $hato_ids[$a - 1]);
//        echo $id_sus[$hato_ids[$a - 1]] + 1 . PHP_EOL;
//    }
//}
