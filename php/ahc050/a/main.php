<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}



$actions = [];
$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];
for($y = 0; $y < $n; $y++){
    for($x = 0; $x < $n; $x++){
        for($dir = 0; $dir < 4; $dir++){
            $y_neighbor = $y + $ys[$dir];
            $x_neighbor = $x + $xs[$dir];

            if($maps[$y][$x] === '.') {
                $maps[$y][$x] = '#';
                $actions[] = [$y, $x];
            }
        }
    }
}

foreach ($actions as [$y, $x]){
    echo "{$y} {$x}" . PHP_EOL;
}

