<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$colors = array_fill(0, $n, null);
for($i = 0; $i < $q; $i++) {
    [$u, $v] = fscanf(STDIN, "%d %d");
    $u--; $v--;

    // TODO 一斉にひっくり返ることがある
}

