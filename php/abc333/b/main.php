<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$s1, $s2] = str_split(trim(fgets(STDIN)));
[$t1, $t2] = str_split(trim(fgets(STDIN)));

$map = [
    'A' => 0,
    'B' => 1,
    'C' => 2,
    'D' => 3,
    'E' => 4,
];

$s_length = min(abs($map[$s1] - $map[$s2]), $map[$s2] + 5 - $map[$s1], $map[$s1] + 5 - $map[$s2]);
$t_length = min(abs($map[$t1] - $map[$t2]), $map[$t2] + 5 - $map[$t1], $map[$t1] + 5 - $map[$t2]);

if($s_length == $t_length) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}

