<?php

ini_set('memory_limit', '1000M');

[$n, $k] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
//$permutations = [];
//generateAllPermutations($permutations, str_split($s), strlen($s));
//$caches = [];
//$permutation_tmps = [];
//foreach ($permutations as $permutation) {
//    $permutation = implode('', $permutation);
//    if(isset($caches[$permutation])) {
//        continue;
//    }
//
//    $caches[$permutation] = true;
//    $permutation_tmps[] = $permutation;
//}
//$permutations = $permutation_tmps;
//$ans = 0;
//foreach ($permutations as $permutation) {
//   for($i = 0; $i <= $n - $k; $i++) {
//       $string = substr($permutation, $i, $k);
//       if($string == strrev($string)) {
//           $ans++;
//           break;
//       }
//   }
//}
//echo count($permutations) - $ans . PHP_EOL;

$target = range(0, 8);
$start = microtime(true);
$permutations = [];
generateAllPermutations($permutations, $target, count($target));
//generateAllPermutationStrs(implode('', $target));
echo microtime(true) - $start . PHP_EOL;

function generateAllPermutations(array &$permutations, array $array, int $k, array $prefix_values = []): void {
    $array_length = count($array);
    // 再起完了条件
    if ($k === 0) {
        $permutations[] = array_slice($prefix_values, 0, 9);
        return;
    }

    for ($i = 0; $i < $array_length; $i++) {
        $value = $array[$i]; // 1文字選択
        $remain_values = array_merge(array_slice($array, 0, $i), array_slice($array, $i + 1)); // 残りの値
        $prefix_values[] = $value;
        generateAllPermutations($permutations, $remain_values, $k - 1, $prefix_values);
        array_pop($prefix_values);
    }
}




function generateAllPermutationStrs(string $text): array {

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


// $ans = 0;
// $chars = str_split($s);
// sort($chars);
// $is_success = true;
// $permutation_count = 0;
// while($is_success) {
//     $permutation = implode($chars);
//     $is_found = false;
//     for($i = 0; $i <= $n - $k; $i++) {
//         $string = substr($permutation, $i, $k);
//         if($string == strrev($string)) {
//             $is_found = true;
//             break;
//         }
//     }
//     if($is_found) {
//         $ans++;
//     }
//     $is_success = generateNextPermutation($chars);
//     $permutation_count++;
// }
// echo $permutation_count - $ans . PHP_EOL;



function generateNextPermutation(array &$chars): bool {
    $char_number = count($chars);
    // 末尾から文字列順になっている2文字を特定する($iを探索)
    // acb の acの発見
    for ($i = $char_number - 2; $i >= 0; $i--) {
        if ($chars[$i] < $chars[$i + 1]) {
            break;
        }
    }
    // バリデーション(文字列順がない場合、抜け出す)
    if ($i < 0) {
        return false;
    }

    // 末尾から$iより文字列順が大きな最初の$jを探索
    // acb の bの発見
    for ($j = $char_number - 1; $j > $i; $j--) {
        if ($chars[$i] < $chars[$j]) {
            break;
        }
    }

    // $iと$jの間の文字の入れ替え
    // acbを並び替えて、bacにする
    [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
    for ($k = $i + 1, $l = $char_number - 1; $k < $l; $k++, $l--) {
        [$chars[$k], $chars[$l]] = [$chars[$l], $chars[$k]];
    }
    return true;
}



//$chars = str_split($s);
//sort($chars);
//$ans = 0;
//do {
//	$ans++;
//	for ($i = 0; $i < $n - $k + 1; $i++) {
//		$is_palindrome = true;
//		for ($j = 0; $j < $k / 2; $j++) {
//			if ($chars[$i + $j] != $chars[$i + $k - 1 - $j]) {
//				$is_palindrome = false;
//				break;
//			}
//		}
//		if ($is_palindrome) {
//			$ans--;
//			break;
//		}
////		$sub_string = array_slice($chars, $i, $k);
////		if($sub_string === array_reverse($sub_string)) {
////			$ans--;
////			break;
////		}
//	}
//} while(generateNextPermutation($chars));
//echo $ans . PHP_EOL;
//
//// next_permutation関数を定義する
//function generateNextPermutation(array &$chars): bool {
//	$char_number = count($chars);
//	// 末尾から文字列順になっている2文字を特定する($iを探索)
//	// acb の acの発見
//	for ($i = $char_number - 2; $i >= 0; $i--) {
//		if ($chars[$i] < $chars[$i + 1]) {
//			break;
//		}
//	}
//	// バリデーション(文字列順がない場合、抜け出す)
//	if ($i < 0) {
//		return false;
//	}
//
//	// 末尾から$iより文字列順が大きな最初の$jを探索
//	// acb の bの発見
//	for ($j = $char_number - 1; $j > $i; $j--) {
//		if ($chars[$i] < $chars[$j]) {
//			break;
//		}
//	}
//
//	// $iと$jの間の文字の入れ替え
//	// acbを並び替えて、bacにする
//	list($chars[$i], $chars[$j]) = array($chars[$j], $chars[$i]);
//	for ($k = $i + 1, $l = $char_number - 1; $k < $l; $k++, $l--) {
//		list($chars[$k], $chars[$l]) = array($chars[$l], $chars[$k]);
//	}
//	return true;
//}
//
//
//
//
//
//
//
//
//
//
//
//
//
//
////$all_permutations = generateAllPermutations($s);
////$all_permutations = array_values(array_unique($all_permutations));
////$ans = count($all_permutations);
////foreach($all_permutations as $permutation) {
////	for ($i = 0; $i < $n - $k + 1; $i++) {
////		$sub_string = substr($permutation, $i, $k);
////		if($sub_string === strrev($sub_string)) {
////			$ans--;
////			break;
////		}
////	}
////}
////
////echo $ans . PHP_EOL;
////
////
////function generateAllPermutations(string $s): array {
////	// 再帰完了条件
////	if(strlen($s) === 1) {
////		return [$s];
////	}
////
////	$all_permutations = [];
////	for($i = 0; $i < strlen($s); $i++) {
////		$prefix = substr($s, 0, $i);
////		$suffix = substr($s, $i + 1);
////
////		$permutations = generateAllPermutations($prefix . $suffix);
////		foreach ($permutations as $permutation) {
////			$all_permutations[] = $s[$i] . $permutation;
////		}
////	}
////
////	return $all_permutations;
////}


