<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
for($i = 0; $i < $h; $i++) {
    $grids[] = array_fill(0, $w, true);
}

for($i = 0; $i < $h; $i++) {
    $anss = [];
    for ($j = 0; $j < $w; $j++) {
        $ans = 0;
        if(isset($grids[$i - 1][$j])) {
            $ans++;
        }
        if(isset($grids[$i][$j - 1])) {
            $ans++;
        }
        if(isset($grids[$i + 1][$j])) {
            $ans++;
        }
        if(isset($grids[$i][$j + 1])) {
            $ans++;
        }
        $anss[] = $ans;
    }
    echo implode(' ', $anss) . PHP_EOL;
}