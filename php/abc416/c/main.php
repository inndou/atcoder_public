<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k, $x] = fscanf(STDIN, "%d %d %d");

//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = [];
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $ss[] = $s;
}

$cnt = 0;
$global_keys = [];
dfs(0, []);

sort($global_keys);

echo $global_keys[$x - 1] . PHP_EOL;

function dfs($depth, $keys)
{
    global $global_keys, $n, $num_in_shop_max, $maps;

    if ($depth === $num_in_shop_max + 1) {
        return;
    }
    if ($depth === $num_in_shop_max){
        $ans_can = '';
        foreach ($keys as $key_value) {
            $ans_can .= $maps[$key_value];
        }
        $global_keys[] = $ans_can;
    }


    for($i = 0; $i < $n; $i++) {
        array_push($keys, $i);
        dfs($depth + 1, $keys);
        array_pop($keys);
    }
}



//$text = generateAllPermutations(strval(implode('', range(0, $n - 1))));
//
//$ans = '';
//for($i = 0; $i < $k; $i++) {
//    $key = $text[$x][$i];
//    $ans += $ss[$key];
//}
//echo $ans . PHP_EOL;
//
//function generateAllPermutations(string $text): array {
//
//    $text_length = strlen($text);
//
//    // 再起完了条件
//    if(isset($memo[$text])) {
//        return $memo[$text];
//    }
//    if ($text_length < 2) {
//        return [$text];
//    }
//
//    $permutations = [];
//    for ($i = 0; $i < $text_length; $i++) {
//        $char = $text[$i]; // 1文字選択
//        $remain_char = substr($text, 0, $i) . substr($text, $i + 1); // 残りの文字列
//
//        $all_permutations = generateAllPermutations($remain_char);
//        $memo[$remain_char] = $all_permutations;
//        foreach ($all_permutations as $permutation) {
//            $permutations[] = $char . $permutation;
//        }
//    }
//
//    return $permutations;
//}