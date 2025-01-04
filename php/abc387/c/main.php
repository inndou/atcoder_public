<?php

//[$n] = fscanf(STDIN, "%d");
[$l, $r] = fscanf(STDIN, "%s %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}




$memo = [];
function generateAllPermutations(string $text): array {
    global $memo;

    $text_length = strlen($text);

    // 再起完了条件
    if(isset($memo[$text])) {
        return $memo[$text];
    }
    if ($text_length < 2) {
        return [$text];
    }

    $permutations = [];
    for ($i = 0; $i < $text_length; $i++) {
        $char = $text[$i]; // 1文字選択
        $remain_char = substr($text, 0, $i) . substr($text, $i + 1); // 残りの文字列

        $all_permutations = generateAllPermutations($remain_char);
        $memo[$remain_char] = $all_permutations;
        foreach ($all_permutations as $permutation) {
            $permutations[] = $char . $permutation;
        }
    }

    return $permutations;
}