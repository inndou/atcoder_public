<?php

[$t] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$px, $py, $qx, $qy, $rx, $ry, $sx, $sy] = fscanf(STDIN, "%d %d %d %d %d %d %d %d");

    if(($qy - $py) * ($sx - $rx) === ($sy - $ry) * ($qx - $px)) { // 並行
        if(($ry + $sy - $py - $qy) * ($qy - $py) === - ($rx + $sx - $px - $qx) * ($qx - $px)) { // 直行
            echo 'Yes' . PHP_EOL;
        } else {
            echo 'No' . PHP_EOL;
        }
    } else { // 並行でない
        echo 'Yes' . PHP_EOL;
    }
}
