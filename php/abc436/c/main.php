<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");

//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



$centers = [];
$corners = [];
$edges = [];
$ans = 0;
for($i = 0; $i < $m; $i++) {
    [$y, $x] = fscanf(STDIN, "%d %d");

    // 存在確認
    if (isset($centers[$y][$x]) === true) { // 中心が中心
        continue;
    }
    if (isset($corners[$y][$x]) === true) { // 四隅が中心
        continue;
    }
    if (isset($edges[$y][$x]) === true) { // 辺が中心
        continue;
    }

    $ans++;
    $centers[$y][$x] = true;
    $corners[$y - 1][$x - 1] = true;
    $corners[$y - 1][$x + 1] = true;
    $corners[$y + 1][$x - 1] = true;
    $corners[$y + 1][$x + 1] = true;
    $edges[$y - 1][$x] = true;
    $edges[$y + 1][$x] = true;
    $edges[$y][$x - 1] = true;
    $edges[$y][$x + 1] = true;
}
echo $ans . PHP_EOL;

