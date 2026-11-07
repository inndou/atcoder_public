<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $n, $q] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$rows = [];
$columns = [];
for($i = 0; $i < $n; $i++) {
    [$r, $c] = fscanf(STDIN, "%d %d);
    $r--;$c--;
    $rows[$r] ??= 0;
    $columns[$c] ??= 0;
    $rows[$r]++;
    $columns[$c]++;
}






