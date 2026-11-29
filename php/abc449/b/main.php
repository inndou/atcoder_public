<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $q] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$height = $h;
$width = $w;
for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1) {
        $r = $queries[1];
        echo $r * $width . PHP_EOL;
        $height -= $r;
    } else {
        $c = $queries[1];
        echo $c * $height . PHP_EOL;
        $width -= $c;
    }
}

