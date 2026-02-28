<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = [];
for($i = 0; $i < $n; $i++) {
    $kcs = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $cs = array_map(fn($x) => $x - 1, array_slice($kcs, 1));
    $graphs[] = $cs;
}
print_r($graphs);