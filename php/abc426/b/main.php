<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = str_split($s);
$s_counts = array_count_values($ss);
foreach ($s_counts as $key => $value) {
    if($value === 1) {
        echo $key . PHP_EOL;
    }
}
