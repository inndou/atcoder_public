<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$ps = [];
while ($stdin = trim(fgets(STDIN))) {
	$ps[] = array_map('intval', explode(' ', $stdin));
}

$dists = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < 3; $j++) {
        $dists[$i] += $ps[$i][$j];
    }
}

//var_dump($dists);
$dist_sorteds = $dists;
rsort($dist_sorteds);
//var_dump($dist_sorteds);
$k_value = $dist_sorteds[$k - 1];
//echo $k_value . PHP_EOL;

for($i = 0; $i < $n; $i++) {
    if($dists[$i] + 300 >= $k_value) {
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }
}
