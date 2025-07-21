<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
while ($stdin = trim(fgets(STDIN))) {
    $abs[] = array_map('intval', explode(' ', $stdin));
}

$diff_as = [];
for ($i = 0; $i < $m; $i++) {
    [$a, $b] = $abs[$i];
    $diff_as[$a - $b] ??= $a;
    $diff_as[$a - $b] = min($diff_as[$a - $b], $a);
}

ksort($diff_as);
$diff_as_queue = new SplQueue();
foreach ($diff_as as $diff => $a) {
    $diff_as_queue->enqueue([$diff, $a]);
}


[$diff, $a] = $diff_as_queue->dequeue(); // 初期化
$ans = 0;
while (true) { // ループ
    if($a <= $n) {
        $ans += intdiv($n - $a, $diff) + 1;
        $n -= (intdiv($n - $a, $diff) + 1) * $diff;
    } else {
        if($diff_as_queue->isEmpty()) {
            break;
        }
        [$diff, $a] = $diff_as_queue->dequeue();
    }

    if($n <= 0) {
        break;
    }
}

echo $ans . PHP_EOL;

