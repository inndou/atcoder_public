<?php

# $mapsの変数名を分かりやすく$research_orders

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$answers = [];
while ($stdin = trim(fgets(STDIN))) {
	$answers[] = str_split($stdin);
}

$scores = range(1, $n);
for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $m; $j++) {
        if($answers[$i][$j] === 'o') {
            $scores[$i] += $as[$j];
        }
    }
}

arsort($as);
$research_orders = array_keys($as);

for($i = 0; $i < $n; $i++) {
    $score_max = PHP_INT_MIN;
    $score = $scores[$i];
    for($j = 0; $j < $n; $j++) {
        if($i === $j) continue;
        $score_max = max($score_max, $scores[$j]);
    }

    if($score_max < $score) {
        echo '0' . PHP_EOL;
        continue;
    }
    $cnt = 0;
    foreach ($research_orders as $value) { // 貪欲
        if($answers[$i][$value] === 'x') {
            $cnt++;
            $score += $as[$value];
            if($score_max < $score) {
                echo $cnt . PHP_EOL;
                break;
            }
        }
    }
}
