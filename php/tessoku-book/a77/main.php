<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $l] = fscanf(STDIN, "%d %d");
[$k] = fscanf(STDIN, "%d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = [0, ...$as, $l];
$diffs = [];
for($i = 1; $i < count($as); $i++) {
    $diffs[$i - 1] = $as[$i] - $as[$i - 1];
}
//print_r($diffs);
function canCut(array $diffs, int $min_length, int $cut_cnt_max): bool {
    $sum = 0;
    $cut_cnt = 0;
    $can_cut = true;
    for($i = 0; $i < count($diffs); $i++) {

        if($sum > $min_length) {
            $cut_cnt++;
            $sum = $diffs[$i];
            continue;
        }
        $sum += $diffs[$i];
    }
    if($sum > $min_length) {
        $cut_cnt++;
        $sum = $diffs[$i - 1];
    }

    if($cut_cnt > $cut_cnt_max) {
        $can_cut = false;
    }
    return $can_cut;
}

$ok = -1;
$ng = 10 ** 10;
while($ng - $ok > 1) {
    $mid = intdiv($ok + $ng, 2);
    if(canCut($diffs, $mid, $k)) {
        $ng = $mid;
    } else {
        $ok = $mid;
    }
}
echo $ok + 1 . PHP_EOL;

//echo '26:' . canCut($diffs, 26, $k) . PHP_EOL;

//echo '1:' . canCut($diffs, 1, $k) . PHP_EOL;
//echo '2:' . canCut($diffs, 2, $k) . PHP_EOL;
//echo '3:' . canCut($diffs, 3, $k) . PHP_EOL;
//echo '4:' . canCut($diffs, 4, $k) . PHP_EOL;
//echo '5:' . canCut($diffs, 5, $k) . PHP_EOL;
//echo '6:' . canCut($diffs, 6, $k) . PHP_EOL;
//echo '7:' . canCut($diffs, 7, $k) . PHP_EOL;
//echo '8:' . canCut($diffs, 8, $k) . PHP_EOL;
//echo '9:' . canCut($diffs, 9, $k) . PHP_EOL;
//echo '10:' . canCut($diffs, 10, $k) . PHP_EOL;
//echo '11:' . canCut($diffs, 11, $k) . PHP_EOL;
//echo '12:' . canCut($diffs, 12, $k) . PHP_EOL;
//echo '13:' . canCut($diffs, 13, $k) . PHP_EOL;
//echo '14:' . canCut($diffs, 14, $k) . PHP_EOL;
//echo '15:' . canCut($diffs, 15, $k) . PHP_EOL;
//echo '16:' . canCut($diffs, 16, $k) . PHP_EOL;
//echo '17:' . canCut($diffs, 17, $k) . PHP_EOL;
//echo '18:' . canCut($diffs, 18, $k) . PHP_EOL;
//echo '19:' . canCut($diffs, 19, $k) . PHP_EOL;


