<?php

[$a, $b, $c, $d, $e] = fscanf(STDIN, "%d %d %d %d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dists = [];
for($i = 1; $i < 1 << 5; $i++) {
    $score = 0;
    $str = '';
    if($i & 1 << 0) {
        $str .= 'A';
        $score += $a;
    }
    if($i & 1 << 1) {
        $str .= 'B';
        $score += $b;
    }
    if($i & 1 << 2) {
        $str .= 'C';
        $score += $c;
    }
    if($i & 1 << 3) {
        $str .= 'D';
        $score += $d;
    }
    if($i & 1 << 4) {
        $str .= 'E';
        $score += $e;
    }
    $dists[$str] = $score;
}
$dist_tmps = $dists;
uksort($dists, function($a, $b) use ($dist_tmps) {
    if($dist_tmps[$b] === $dist_tmps[$a]) {
        return $a <=> $b;
    } else {
        return $dist_tmps[$b] - $dist_tmps[$a];
    }
});

foreach ($dists as $key => $value) {
    echo $key . PHP_EOL;
}



