<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n, ['R' => PHP_INT_MIN, 'P' => PHP_INT_MIN, 'S' => PHP_INT_MIN]); // TODO 0でok?

if($s[0] === 'R') {
    $dps[0]['R'] = 0;
    $dps[0]['P'] = 1;
} else if($s[0] === 'P') {
    $dps[0]['P'] = 0;
    $dps[0]['S'] = 1;
} else if($s[0] === 'S') {
    $dps[0]['S'] = 0;
    $dps[0]['R'] = 1;
}


for($i = 1; $i < $n; $i++) {
    $b_char = $s[$i];
    foreach ($dps[$i - 1] as $a_char_prev => $cnt) {

        if ($a_char_prev !== 'R' && jankenFromA('R', $b_char) >= 0) {
            $dps[$i]['R'] = max(
                $dps[$i]['R'],
                $dps[$i - 1][$a_char_prev] + jankenFromA('R', $b_char)
            );
        }
        if ($a_char_prev !== 'P' && jankenFromA('P', $b_char) >= 0) {
            $dps[$i]['P'] = max(
                $dps[$i]['P'],
                $dps[$i - 1][$a_char_prev] + jankenFromA('P', $b_char)
            );
        }
        if ($a_char_prev !== 'S' && jankenFromA('S', $b_char) >= 0) {
            $dps[$i]['S'] = max(
                $dps[$i]['S'],
                $dps[$i - 1][$a_char_prev] + jankenFromA('S', $b_char)
            );
        }
    }
}

echo max($dps[$n - 1]) . PHP_EOL;

function jankenFromA(string $a_char, string $b_char): int {
    if($a_char === $b_char) {
        return 0;
    } else if(
        ($a_char === 'R' && $b_char === 'P')
        || ($a_char === 'P' && $b_char === 'S')
        || ($a_char === 'S' && $b_char === 'R')
    ) {
        return -1;
    } else {
        return 1;
    }
}








//$dp[0] = [
//	'R' => 0,
//	'S' => 0,
//	'P' => 0
//];
//
//for($i = 0; $i < $n; $i++) {
//	// 種類分け
//	$enemy_char = $s[$i];
//	$win_char = '';
//	$even_char = '';
//	if($s[$i] === 'R') {
//		$win_char = 'P';
//		$even_char = 'R';
//	} else if($s[$i] === 'P') {
//		$win_char = 'S';
//		$even_char = 'P';
//	} elseif($s[$i] === 'S') {
//		$win_char = 'R';
//		$even_char = 'S';
//	}
//
//	foreach (['R', 'S', 'P'] as $my_char) {
//		foreach ($dp[$i] as $my_char_before => $value) {
//			if($my_char === $my_char_before) {
//				$dp[$i + 1][$my_char] = $dp[$i + 1][$my_char] ?? -1;
//				continue; // 前回と同じ場合は、抜け出し
//			}
//			if($value === -1) {
//				continue; // 前回が負けの場合は、抜け出し
//			}
//
//			if($my_char === $win_char) {
//				$dp[$i + 1][$my_char] = max($dp[$i + 1][$my_char] ?? 0, $value + 1);
//			} else if($my_char === $even_char) {
//				$dp[$i + 1][$my_char] = max($dp[$i + 1][$my_char] ?? 0, $value);
//			} else {
//				$dp[$i + 1][$my_char] = $dp[$i + 1][$my_char] ?? -1;
//			}
//		}
//	}
//}
//
//echo max($dp[$n]) . PHP_EOL;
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
//
//
//
//
