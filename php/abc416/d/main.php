<?php

[$t] = fscanf(STDIN, "%d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n, $m] = fscanf(STDIN, "%d %d");
    $as = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $bs = array_map('intval', explode(' ', trim(fgets(STDIN))));



}
