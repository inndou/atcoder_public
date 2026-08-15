<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$que1 = new SplPriorityQueue();
$que2 = new SplPriorityQueue();

for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    if($a > 0) {
        $que1->insert($a, -$a);
    } else {
        $que2->insert($a, $a);
    }
}

$cur = 0;
$ans = 0;
while($que1->isEmpty() === false || $que2->isEmpty() === false) {
    if($que1->isEmpty() === false) {
        $a1 = $que1->top();
    } else {
        $a2 = $que2->extract();
        $ans += $cur - $a2;
        $cur = $a2;
        continue;
    }
    if($que2->isEmpty() === false) {
        $a2 = $que2->top();
    } else {
        $a1 = $que1->extract();
        $ans += $a1 - $cur;
        $cur = $a1;
        continue;
    }

    if($a1 - $cur > $cur - $a2) {
        $que2->extract();
        $ans += $cur - $a2;
        $cur = $a2;
    } else if($a1 - $cur < $cur - $a2) {
        $que1->extract();
        $ans += $a1 - $cur;
        $cur = $a1;
    } else {
        $que2->extract();
        $ans += $cur - $a2;
        $cur = $a2;
    }
}

echo $ans . PHP_EOL;


