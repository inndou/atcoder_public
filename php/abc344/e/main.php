<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
[$q] = fscanf(STDIN, "%d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$prevs = array_fill(0, $n, -1);
//$nexts = array_fill(0, $n, -1);
$prevs[$as[0] - 1] = -1;
$nexts[$as[$n - 1] - 1] = -1;
for($i = 1; $i < $n; $i++) {
    $prevs[$as[$i] - 1] = $as[$i - 1] - 1;
    $nexts[$as[$i - 1] - 1] = $as[$i] - 1;
}
//var_dump($fronts);
//var_dump($backs);
for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1) {
        $x = $queries[1] - 1;
        $y = $queries[2] - 1;
        if($nexts[$x] === -1) { // 後尾 ok
            $prevs[$y] = $x;
            $nexts[$y] = -1;
            $nexts[$x] = $y;
        } else { // 通常 ok
//        if($fronts[$x] === -1) { // 先頭も同様
            $prevs[$y] = $x;
            $nexts[$y] = $nexts[$x];
            $prevs[$nexts[$x]] = $y;
            $nexts[$x] = $y;
        }

    } else if($queries[0] === 2) {
        $x = $queries[1] - 1;
        if($prevs[$x] === -1) { // 先頭 ok
            unset($prevs[$x]);
            $prevs[$nexts[$x]] = -1; // 後ろを-1
            unset($nexts[$x]);
        } else  if($nexts[$x] === -1) { // 後尾 ok
            unset($nexts[$x]);
            $nexts[$prevs[$x]] = -1; // 前を-1
            unset($prevs[$x]);
        } else { // 通常 ok
            $prevs[$nexts[$x]] =  $prevs[$x];
            $nexts[$prevs[$x]] =  $nexts[$x];
            unset($prevs[$x]);
            unset($nexts[$x]);
        }
    }
}

$front = -1;
foreach($prevs as $key => $value) {
    if($value === -1) {
        $front = $key;
    }
}

$anss = [];
while($front !== -1) {
    $anss[] = $front + 1;
    $front = $nexts[$front];
}
echo implode(' ', $anss) . PHP_EOL;




// TODO 20250919 実際に実装した場合、複雑目。連番で初期値が存在するとは限らない

