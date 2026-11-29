<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");

//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$center_set = [];
$ys = [1, 0, -1, 0, 1, -1, -1, 1];
$xs = [0, 1, 0, -1, 1, 1, -1, -1];
$ans = 0;
for($i = 0; $i < $m; $i++) {
    [$y, $x] = fscanf(STDIN, "%d %d");

    $center = "{$y}:{$x}";
    if(isset($center_set[$center])) continue;
    for($dir = 0; $dir < 8; $dir++) {
        $neighbor_y = $y + $ys[$dir];
        $neighbor_x = $x + $xs[$dir];
        if(isset($center_set[$neighbor_y . ':' . $neighbor_x])) continue 2;
    }
    // 範囲外
    if($y <= 0 || $n <= $y || $x <= 0 || $n <= $x) continue;


    $center_set[$center] = true;
    $ans++;
}
echo $ans . PHP_EOL;

// TODO 20251228 中央や範囲外が忘れがちである


//$centers = [];
//$corners = [];
//$edges = [];
//$ans = 0;
//for($i = 0; $i < $m; $i++) {
//    [$y, $x] = fscanf(STDIN, "%d %d");
//
//    // 存在確認
//    if (isset($centers[$y][$x]) === true) { // 中心が中心
//        continue;
//    }
//    if (isset($corners[$y][$x]) === true) { // 四隅が中心
//        continue;
//    }
//    if (isset($edges[$y][$x]) === true) { // 辺が中心
//        continue;
//    }
//
//    $ans++;
//    $centers[$y][$x] = true;
//    $corners[$y - 1][$x - 1] = true;
//    $corners[$y - 1][$x + 1] = true;
//    $corners[$y + 1][$x - 1] = true;
//    $corners[$y + 1][$x + 1] = true;
//    $edges[$y - 1][$x] = true;
//    $edges[$y + 1][$x] = true;
//    $edges[$y][$x - 1] = true;
//    $edges[$y][$x + 1] = true;
//}
//echo $ans . PHP_EOL;
//
