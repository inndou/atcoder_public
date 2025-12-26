<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_unique = array_unique($as);
sort($a_unique);
$a_unique = array_flip($a_unique);

$anss = [];
for($i = 0; $i < $n; $i++){
    $a = $as[$i];
    $anss[] = $a_unique[$a] + 1;
}
echo implode(' ', $anss) . PHP_EOL;


//$a_uniques = array_unique($as);
//sort($a_uniques, SORT_NUMERIC);
//$anss = [];
//foreach($as as $a) {
//    $anss[] = bisect_left($a_uniques, $a) + 1;
//}
//echo implode(' ', $anss) . PHP_EOL;
//
//function bisect_left(array $as, int $target) {
//    $ok = -1;
//    $ng = count($as);
//
//    while ($ng - $ok > 1) {
//        $mid = intdiv($ok + $ng, 2);
//        if ($as[$mid] < $target) {
//            $ok = $mid;
//        } else {
//            $ng = $mid;
//        }
//    }
//
//    $ok++;
//    return $ok;
//}
//
