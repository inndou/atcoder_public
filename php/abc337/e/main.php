<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$m = 0;
//$mul = 1;
//while($mul <= $n) {
//    $mul *= 2;
//    $m++;
//}

$m = intval(ceil(log($n, 2)));




echo $m . PHP_EOL;


$as = array_fill(0, $m, []);
// 桁ごとに渡す
for($i = 0; $i < $n; ++$i) { // juice
    $bit = base_convert($i, 10, 2);
    $bit = str_pad($bit, $m, 0, STR_PAD_LEFT);
    for($j = 0; $j < $m; ++$j) { // friend
        if($bit[$j] === '1') {
            $as[$j][] = $i + 1;
        }
    }
}

foreach($as as $a_values) {
    echo count($a_values) . ' ' . implode(' ', $a_values) . '' . PHP_EOL;
}

[$s] = fscanf(STDIN, "%s");

for($i = 0; $i < $n; ++$i) { // juice
    $bit = base_convert($i, 10, 2);
    $bit = str_pad($bit, $m, 0, STR_PAD_LEFT);
    if($bit === $s) {
        echo $i + 1 . PHP_EOL;
    }
}




// TODO 20250926 考察 juice 10111 の各桁をそれぞれの人に対応。logのbaseに2を入れ忘れないようにする
// TODO 20251209 python bitの順番を左右で入れ替えない。mはformat(n - 1, 'b')
//   - 次に実行する際は << と |= で実装(慣れる)









