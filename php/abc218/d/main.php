<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$xys = [];
$x_y_dists = [];
$y_x_distss = [];
while ($stdin = trim(fgets(STDIN))) {
	[$x, $y] = explode(' ', $stdin);
    $xys[] = [$x, $y];
    $x_y_dists[$x][$y] = true;
}

$ans = 0;
for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n; $j++) {
        [$x1, $y1] = $xys[$i];
        [$x2, $y2] = $xys[$j];
        // 同じ場合、抜け出す
        if($x1 >= $x2 || $y1 >= $y2) {
            continue;
        }
        if(isset($x_y_dists[$x1][$y2])  && isset($x_y_dists[$x2][$y1])) {
            $ans++;
        }
    }
}

echo $ans . PHP_EOL;


