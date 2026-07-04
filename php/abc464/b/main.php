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
    $grids[] = explode(' ', trim(fgets(STDIN)));
}

$new_grids = $grids;
for($i = 0; $i < $h; $i++) {
    $is_white = true;
    for ($j = 0; $j < $w; $j++) {
        if($grids[$i][$j] === '#') {
            $is_white = false;
            break;
        }
    }
    if($is_white === true) {

    }
}
