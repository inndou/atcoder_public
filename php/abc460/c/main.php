<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as);
sort($bs);

$ans = 0;
$que = new SplQueue();
for($i = 0; $i < $m; $i++) {
    $que->enqueue($bs[$i]);
}
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    while($que->isEmpty() === false) {
        $b = $que->bottom();
        if($a * 2 >= $b) {
            $que->dequeue();
            $ans++;
            break;
        }
        break;
    }
}
echo $ans . PHP_EOL;


