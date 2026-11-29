<?php

[$x] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$len = strlen($x);
$ss = generateAllPermutationStrs($x);
sort($ss);

for($i = 0; $i < count($ss); $i++) {
    $target = ltrim($ss[$i], '0');
    if(strlen($target) === $len) {
        echo $target . PHP_EOL;
        exit;
    }
}


function generateAllPermutations(string $text): array {

    $text_length = strlen($text);

    // 再起完了条件
    if ($text_length <= 1) {
        return [$text];
    }

    $permutations = [];
    for ($i = 0; $i < $text_length; $i++) {
        $char = $text[$i]; // 1文字選択
        $remain_char = substr($text, 0, $i) . substr($text, $i + 1); // 残りの文字列

        $all_permutations = generateAllPermutationStrs($remain_char);
        foreach ($all_permutations as $permutation) {
            $permutations[] = $char . $permutation;
        }
    }

    return $permutations;
}

