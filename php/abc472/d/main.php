<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
for($i = 0; $i < $h; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $grids[] = str_split($s);
}

$bom_rows = [];
$bom_columns = [];
for($i = 0; $i < $h; $i++) {
    for($j = 0; $j < $w; $j++) {
        if($grids[$i][$j] === '#') {
            $bom_rows[$i] = true;
            $bom_columns[$j] = true;
        }
    }
}


$starts = [];
for($i = 0; $i < $h; $i++) {
    for($j = 0; $j < $w; $j++) {
        if(isset($bom_rows[$i]) || isset($bom_columns[$j])) {
            continue;
        }
        $starts[] = [$i, $j];
    }
}

$queue = new SplQueue();
$dists = array_fill(0, $h, array_fill(0, $w, -1));
foreach($starts as [$i, $j]) {
    $queue->enqueue([$i, $j]);
//    $visiteds[$i][$j] = true;
    $dists[$i][$j] = 0;
}

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];
while ($queue->isEmpty() === false) {
    [$y, $x] = $queue->dequeue();
     $dist = $dists[$y][$x];

     for ($dir = 0; $dir < 4; $dir++) {
         $neighbor_y = $y + $ys[$dir];
         $neighbor_x = $x + $xs[$dir];

         // 範囲外
         if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
             continue;
         }

         if($grids[$neighbor_y][$neighbor_x] === '#') {
             continue;
         }


         // 探索済み
         if($dists[$neighbor_y][$neighbor_x] !== -1) {
             continue;
         }

         // 距離
         if($dist + 1 > $k) {
             continue;
         }

         $queue->enqueue([$neighbor_y, $neighbor_x]);
         $dists[$neighbor_y][$neighbor_x] = $dist + 1;
     }
}

$ans = 0;
for($i = 0; $i < $h; $i++) {
    for($j = 0; $j < $w; $j++) {
        $dist = $dists[$i][$j];
        if($dist >= 0 && $dist <= $k) {
            $ans++;
        }
    }
}

//print_r($bom_columns);
//print_r($bom_rows);
//print_r($starts);
//print_r($dists);
//
echo $ans . PHP_EOL;










