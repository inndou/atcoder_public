<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ss = array_merge($bs, $as);
$z_length = count($ss);

// Z配列
$zs = array_fill(0, $z_length, 0);
if ($n > 0) {
    $zs[0] = $z_length;
}

$i = 1;
$j = 0;
while ($i < $z_length) {
    while ($i + $j < $z_length && $ss[$j] === $ss[$i + $j]) {
        $j++;
    }
    $zs[$i] = $j;

    // 1文字も一致しない場合、次の文字
    if ($j === 0) {
        $i++;
        continue;
    }

    // 1文字以上一致した場合、Z配列のコピー
    $k = 1;
    while ($k < $j && $k + $zs[$k] < $j) { // はみ出した部分はコピーしない
        $zs[$i + $k] = $zs[$k];
        $k++;
    }

    // 文字のジャンプ
    $i += $k;
    // 残りの一致長へと変更
    $j -= $k;
}

//echo implode(' ', $zs) . PHP_EOL;
//echo implode(' ', array_slice($zs, $m)) . PHP_EOL;
$zs = array_slice($zs, $m);

$index = -1;
for($i = 0; $i < $n; $i++) {
    $z = $zs[$i];
    if($z >= $m) {
        $index = $i + 1;
        break;
    }
}
echo $index . PHP_EOL;


