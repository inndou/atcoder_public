<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $k] = fscanf(STDIN, "%d %d %d");
$hs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($hs);
sort($bs);

$hs = array_slice($hs, 0, $k);
$bs = array_slice($bs, $m - $k);

//print_r($hs);
//print_r($bs);

for($i = 0; $i < $k; $i++) {
    if($hs[$i] > $bs[$i]) {
        echo 'No' . PHP_EOL;
        exit;
    }
}
echo 'Yes' . PHP_EOL;

//
//$i = 0;
//$j = 0;
//$ans = 0;
//while($i < $n) {
//    $head = $hs[$i];
//    if($j >= $m) {
//        break;
//    }
//    $body = $bs[$j];
//    $j++;
//    if($head > $body) {
//        continue;
//    }
//    $i++;
//    $ans++;
//}
//
//if($ans >= $k) {
//    echo 'Yes' . PHP_EOL;
//} else {
//    echo 'No' . PHP_EOL;
//}
//echo $ans . PHP_EOL;

// TODO $hsの小さい方からk個と$bs大きい方からk個のみを抜き出す。それぞれ小さい方からの並び替えで比較











//rsort($hs);
//rsort($bs);
//
//$j = 0;
//$ans = 0;
//for($i = 0; $i < $m; $i++) {
//    while($j < $n && $hs[$j] > $bs[$i]) {
//        $j++;
//    }
//
//    if($j >= $n) {
//        break;
//    }
////    echo $hs[$j] . ':' . $bs[$i] . PHP_EOL;
//
//    $ans++;
//    $j++;
//}
////echo $ans . PHP_EOL;
//if($ans >= $k) {
//    echo 'Yes' . PHP_EOL;
//} else {
//    echo 'No' . PHP_EOL;
//}
//
