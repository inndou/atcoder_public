<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$xs = array_unique($xs);

sort($xs);

$gap_lengths = [];
$xs_news = [];
for($i = 1; $i < count($xs); $i++) {
    if($xs[$i] == $xs[$i - 1]) {
        continue;
    }
    $gap_lengths[] = $xs[$i] - $xs[$i - 1];
    $xs_news[] = $xs[$i - 1];
}
$xs_news[] = $xs[$i - 1];

sort($gap_lengths);
$ans = 0;
for($i = 0; $i < count($gap_lengths) + 1 - $m; $i++) {
    $ans += $gap_lengths[$i];
}
echo $ans . PHP_EOL;

//arsort($gap_lengths);
//
//$cut_indexes = [];
//$i = 0;
//foreach($gap_lengths as $key => $values) {
//    if($i >= $m - 1) {
//        break;
//    }
//    $cut_indexes[] = $key;
//    $i++;
//}
//
//sort($cut_indexes);
//
//if(count($cut_indexes) == 0) {
//    echo $xs_news[count($xs_news) - 1] - $xs_news[0] . PHP_EOL;
//    exit;
//}
//
//$ans = 0;
//$start = -1;
//for($i = 0; $i < count($xs_news); $i++) {
//    if($start == -1) {
//        $start = $xs_news[$i];
//        $cut_index = array_shift($cut_indexes);
//    }
//
//    if($i == $cut_index) {
//        $end = $xs_news[$i];
//        $ans += ($end - $start) * 2;
//        $start = -1;
//    }
//}
//
//if($start !== -1) {
//    $end = $xs_news[count($xs_news) - 1];
//    $ans += ($end - $start) * 2;
//}
//
//echo intdiv($ans, 2) . PHP_EOL;




