<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $h, $m] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
while ($stdin = trim(fgets(STDIN))) {
	$abs[] = array_map('intval', explode(' ', $stdin));
}


$dps = array_fill(0, $n + 1, array_fill(0, $h + 1, -1));
$dps[0][$h] = $m; // 初期値
for($i = 0; $i < $n; $i++) { // ターン数・モンスターの減少
    [$a, $b] = $abs[$i];

    // $j hp, $a
    // $k mp, $b
    for($j = 0; $j <= $h; $j++) {
        if($dps[$i][$j] !== -1) {
            // power
            if($j >= $a) {
                $dps[$i + 1][$j - $a] = max($dps[$i][$j], $dps[$i + 1][$j - $a]);
            }
            // magic
            if($dps[$i][$j] >= $b) {
                $dps[$i + 1][$j] = max($dps[$i][$j] - $b, $dps[$i + 1][$j]);
            }
        }
    }
}

$ans = 0;
for($i = 1; $i <= $n; $i++) { // ターン数・モンスターの減少
    for ($j = 0; $j <= $h; $j++) {
        if ($dps[$i][$j] >= 0) {
            $ans++;
            break;
        }
    }
}

echo $ans . PHP_EOL;
