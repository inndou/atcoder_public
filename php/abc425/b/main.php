<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = array_fill(0, $n, false);
for($i = 0; $i < $n; $i++) {
    if($as[$i] === -1) {
        continue;
    }
    $a = $as[$i] - 1;
    if($dists[$a] === true) {
        echo 'No' . PHP_EOL;
        exit;
    } else {
        $dists[$a] = true;
    }
}

$anss = [];
$js = new SplQueue();
for($i = 0; $i < $n; $i++) {
    if($dists[$i] === false) {
        $js->enqueue($i);
    }
}


for($i = 0; $i < $n; $i++) {
    if($as[$i] === -1) {
        $anss[] = $js->dequeue() + 1;
    } else {
        $anss[] = $as[$i];
    }
}
echo 'Yes' . PHP_EOL;
echo implode(' ', $anss) . PHP_EOL;

