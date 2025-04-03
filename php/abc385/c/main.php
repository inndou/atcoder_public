<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$hs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$bills = [];
for($i = 0; $i < $n; $i++) {
    $h = $hs[$i];
    $bills[$h][] = $i;
}


foreach ($bills as $height => $dists) {
    for($i = 0; $i < $n; $i++) {
        foreach($dists as $dist) {
            $diff = abs($dist - $i);
            if($diff % 2 === 0) {
                $ans++;
            }
        }

    }


}