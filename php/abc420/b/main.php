<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
for ($i = 0; $i < $n; $i++) {
    $stdin = trim(fgets(STDIN));
	$ss[] = str_split($stdin);
}

$scores = array_fill(0, $n, 0);
for($i = 0; $i < $m; $i++) {
    $y = 0;
    for($j = 0; $j < $n; $j++) {
        if($ss[$j][$i] === '1') {
            $y++;
        }
    }
    $x = $n - $y;

    if($x === 0 || $y === 0) {
        for($j = 0; $j < $n; $j++) {
            $scores[$j] += 1;
        }
    } else if($x < $y) {
        for($j = 0; $j < $n; $j++) {
            if($ss[$j][$i] === '0') {
                $scores[$j] += 1;
            }
        }
    } else {
        for($j = 0; $j < $n; $j++) {
            if($ss[$j][$i] === '1') {
                $scores[$j] += 1;
            }
        }
    }
}

arsort($scores);
$score_pre = -1;
$anss = [];
foreach ($scores as $key => $score) {
    if($score_pre !== -1 && $score !== $score_pre) {
        break;
    }
    $anss[] = $key + 1;
    $score_pre = $score;
}
echo implode(' ', $anss) . PHP_EOL;















