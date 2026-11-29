<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


// $m 人数
// $k $a ... の出力
$m = strlen(decbin($n - 1));

$grids = [];
for($i = 0; $i < $n; $i++) {
    $str = str_pad(decbin($i), $m, '0', STR_PAD_LEFT);
    for($j = 0; $j < $m; $j++) {
//    for($j = $m - 1; $j >= 0; $j--) {
        if($str[$m - $j - 1] == '1') {
            $grids[$j][$i] = '1';
        } else {
            $grids[$j][$i] = '0';
        }

    }
}

$responses = [];
for($i = 0; $i < $m; $i++) {
//    $grid_values = array_reverse($grids[$i]);
    $grid_values = $grids[$i];
    for($j = 0; $j < $n; $j++) {
        $value = $grid_values[$j];
        if($value == '1') {
            $responses[$i][] = $j + 1;
        }
    }
}

echo $m . PHP_EOL;
foreach ($responses as $key => $values) {
    echo count($values) . ' ' . implode(' ', $values) . PHP_EOL;
}

[$s] = fscanf(STDIN, "%s");

$ans_set = [];
for($i = 0; $i < $n; $i++) {
    $str = '';
    for ($j = 0; $j < $m; $j++) {
        $str .= $grids[$j][$i];
    }
    $ans_set[$str] = $i + 1;
}

echo $ans_set[$s] . PHP_EOL;

// $s の入力

// ジュースの番号の出力




//$m = 0;
//$mul = 1;
//while($mul <= $n) {
//    $mul *= 2;
//    $m++;
//}

//$m = intval(ceil(log($n, 2)));
//
//
//
//
//echo $m . PHP_EOL;
//
//
//$as = array_fill(0, $m, []);
//// 桁ごとに渡す
//for($i = 0; $i < $n; ++$i) { // juice
//    $bit = base_convert($i, 10, 2);
//    $bit = str_pad($bit, $m, 0, STR_PAD_LEFT);
//    for($j = 0; $j < $m; ++$j) { // friend
//        if($bit[$j] === '1') {
//            $as[$j][] = $i + 1;
//        }
//    }
//}
//
//foreach($as as $a_values) {
//    echo count($a_values) . ' ' . implode(' ', $a_values) . '' . PHP_EOL;
//}
//
//[$s] = fscanf(STDIN, "%s");
//
//for($i = 0; $i < $n; ++$i) { // juice
//    $bit = base_convert($i, 10, 2);
//    $bit = str_pad($bit, $m, 0, STR_PAD_LEFT);
//    if($bit === $s) {
//        echo $i + 1 . PHP_EOL;
//    }
//}
//



// TODO 20250926 考察 juice 10111 の各桁をそれぞれの人に対応。logのbaseに2を入れ忘れないようにする
// TODO 20251209 python bitの順番を左右で入れ替えない。mはformat(n - 1, 'b')
//   - 次に実行する際は << と |= で実装(慣れる)









