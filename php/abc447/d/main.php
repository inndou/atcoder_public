<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_queue = new SplQueue();
$b_queue = new SplQueue();
$c_queue = new SplQueue();
for($i = 0; $i < strlen($s); $i++) {
    if($s[$i] === 'A') {
        $a_queue->enqueue($i);
    } else if($s[$i] === 'B') {
        $b_queue->enqueue($i);
    } else {
        $c_queue->enqueue($i);
    }
}

$ans = 0;
while ($b_queue->isEmpty() === false) {
    $b = $b_queue->dequeue();

    if($a_queue->isEmpty() === false && $a_queue->bottom() < $b) {
        $has_c = false;
        while($c_queue->isEmpty() === false && $c_queue->bottom() < $b) {
            $c_queue->dequeue();
        }
        if($c_queue->isEmpty() === false && $c_queue->bottom() > $b) {
            $a_queue->dequeue();
            $c_queue->dequeue();
            $ans++;
        }
    }
}
echo $ans . PHP_EOL;




