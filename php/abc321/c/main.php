<?php

declare(strict_types=1);

[$k] = fscanf(STDIN, "%d");

//$text = implode(range(0, 9));

$que = new SplQueue();
$que->enqueue('');

$cnt = 0;
while ($que->isEmpty() === false) {
    $str = $que->dequeue();
    if($str !== '') {
//        echo $str . PHP_EOL;
        $cnt++;
    }
    if($cnt === $k) break;

    for ($i = 0; $i <= 9; $i++) {
        if($str === '' && $i === 0) continue;
        if(strlen($str) > 0 && $str[strlen($str) - 1] <= $i) continue;

        $que->enqueue($str . $i);
    }
}

echo $str . PHP_EOL;



//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$cnt = -1; // 00
//permutation321('', 0);
//
//
//function permutation321($string, $depth = 0) {
//    global $cnt, $k;
//    $length = strlen($string);
//    // 再帰完了条件
//    if($depth === 10) {
////        echo $string . PHP_EOL;
//        $cnt++;
//        if($cnt == $k) {
//            echo $string . PHP_EOL;
//            exit;
//        }
//        return;
//    };
//
//    $suffix = '';
//    if(isset($string[$length - 1])) {
//        $suffix = $string[$length - 1];
//    }
//    for($i = 0; $i < 10; $i++) {
//        if ($suffix !==  '' && $suffix <= $i) {
//            continue;
//        }
//
//        permutation321(ltrim($string . strval($i), '0'), $depth + 1);
//    }
//}


//$anss = [];
//
//dfs(9, '');
////var_dump($anss);
//
//function dfs(int $digit, string $num) {
//    global $anss, $k;
//
//    // 再帰完了条件
//    if($digit < 0) {
//        if($num !== '') {
//            $anss[] = $num;
//        }
//        return;
//    }
//
//    dfs($digit - 1, $num . $digit);
//    dfs($digit - 1, $num);
//}
//
//sort($anss);
//echo $anss[$k] . PHP_EOL;


// TODO 20250829 ある程度時間がかかる 初回の解法がdpのようでいい感じである
// TODO 20251122 深さ優先探索の場合、集めた要素の最後に並び替えが必要なので、時間制限が厳しめ
//   - 幅優先探索が一番楽である




