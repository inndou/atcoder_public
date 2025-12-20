<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $n] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
$dists = [];
for($i = 0; $i < $h; $i++){
	$lines = array_map('intval', explode(' ', trim(fgets(STDIN))));
//    $dist_values = array_fill(0, 90, 0);
//    for($i = 0; $i < $w; $i++){
////        $dist_values[$lines[$i]] ??= 0;
//        $dist_values[$lines[$i]]++;
//    }
//    $dists[] = $dist_values;
    $grids[] = $lines;
}

$bs = [];
for($i = 0; $i < $n; $i++) {
    [$b] = fscanf(STDIN, "%d");
    $bs[] = $b;
}
$ans_max = PHP_INT_MIN;
for($j = 0; $j < $h; $j++){
    $ans = 0;
    for($i = 0; $i < $n; $i++){
        $b = $bs[$i];
        for($k = 0; $k < $w; $k++){
            if($grids[$j][$k] === $b) {
                $ans++;
            }
        }
    }
    $ans_max = max($ans_max, $ans);

}

echo $ans_max . PHP_EOL;

