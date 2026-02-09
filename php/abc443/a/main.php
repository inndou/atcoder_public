<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


echo $s . 's' . PHP_EOL;



// TODO 20260208 偏角ソート
//   - 外積を使って、並び替えを行う
//      - 上が先・下が後、水平右は上・水平左は下
