<?php

[$n] = fscanf(STDIN, "%d");
//[$l, $r] = fscanf(STDIN, "%s %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



function calc($digit, $zero_count) {
    $ans = 0;
    for($i = 1; $i <= $digit; $i++) {
        $ans += pow($digit - 1, $zero_count);
    }

    return $ans;
}

echo calcPosCnt(substr($n, 0, 1) , strlen($n) - 1) . PHP_EOL;


$ans = 0;
for($i = 1; $i <= $n; $i++) {
    $is = str_split($i);
    $is_snake = true;
    foreach($is as $key => $i_value) {
        if($key === 0) {
            continue;
        }
        if($i_value >= $is[0]) {
            $is_snake = false;
            break;
        }
    }

    if($is_snake) {
        $ans++;
    }
}

echo $ans . PHP_EOL;


//$memo = [];
//function generateAllPermutations(string $text): array {
//    global $memo;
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