<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval', explode(' ', $stdin));
    $maps[$a - 1][] = $b - 1;
    $maps[$b - 1][] = $a - 1;
}

$visiteds = array_fill(0, $n, false);

for($i = 0; $i < $n; $i++) {
    if($visiteds[$i] === true) {
        continue;
    }
    $count = 0;
    search($i);
    if($count !== 2) {
        echo 'No' . PHP_EOL;
        exit();
    }
}

function search($node) {
    global $visiteds, $maps, $end_count;

    // 再帰完了条件
    if($visiteds[$node] === true) {
        return;
    }
    $visiteds[$node] = true;
    if(isset($maps[$node]) === false) {
        $end_count = 2;
        return;
    }
    if(count($maps[$node]) === 1) {
        $end_count += 1;
    }
    if(count($maps[$node]) > 2) {
        echo 'No' . PHP_EOL;
        exit();
    }

    foreach ($maps[$node] as $neighbor_node) {
        search($neighbor_node);
    }
}

echo 'Yes' . PHP_EOL;