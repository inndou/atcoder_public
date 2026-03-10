<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$cls = [];
for($i = 0; $i < $m; $i ++) {
    [$c, $l] = fscanf(STDIN, "%d %d");
    $cls[] = [$c, $l];
}

$digit = 0;
$cls = array_reverse($cls);
for($i = 0; $i < $m; $i ++) {
    [$c, $l] = $cls[$i];
}


