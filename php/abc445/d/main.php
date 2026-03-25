<?php

//[$n] = fscanf(STDIN, "%d");
[$h_max, $w_max, $n] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$h_queue = new SplPriorityQueue();
$w_queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    [$h, $w] = fscanf(STDIN, "%d %d");
    $h_queue->insert([$h, $w, $i], $h);
    $w_queue->insert([$h, $w, $i], $w);
}


$is_useds = array_fill(0, $n, false);
$squeue = [$h_max, $w_max];
$x = 0;
$y = 0;
$anss = array_fill(0, $n, []);;
for($i = 0; $i < $n; $i++) {
    // 空回し
    while($h_queue->isEmpty() === false && $is_useds[$h_queue->top()[2]] === true) {
        $h_queue->extract();
    }
    while($w_queue->isEmpty() === false && $is_useds[$w_queue->top()[2]] === true) {
        $w_queue->extract();
    }

    // あてはめ
    if($h_queue->isEmpty() === false && $h_queue->top()[0] === $squeue[0]) {;
        [$h, $w, $j] = $h_queue->extract();
        $squeue[1] -= $w;
        $anss[$j] = [$y + 1, $x + 1];
        $x += $w;
    } else if($w_queue->isEmpty() === false && $w_queue->top()[1] === $squeue[1]) {
        [$h, $w, $j] = $w_queue->extract();
        $squeue[0] -= $h;
        $anss[$j] = [$y + 1, $x + 1];
        $y += $h;
    }

    $is_useds[$j] = true;
}

foreach ($anss as [$y, $x]) {
    echo $y . ' ' . $x . PHP_EOL;
}




