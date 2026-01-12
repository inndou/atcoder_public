<?php


// bisect_left 相当の関数を用意（単純な2分探索で実装）
function bisect_left(array $arr, int $x): int
{
    $left = 0;
    $right = count($arr);
    while ($left < $right) {
        $mid = intdiv($left + $right, 2);
        if ($arr[$mid] < $x) {
            // $x より小さい場合、探索範囲を右寄せ
            $left = $mid + 1;
        } else {
            // $x 以上の場合、右端を mid に
            $right = $mid;
        }
    }
    return $left;
}

// 標準入力から N を読み取り
[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dps = [];
$length = 0;
$lisPoss = []; // $posを利用する問題で使用する

for ($i = 0; $i < $n; $i++) {
    $pos = bisect_left($dps, $as[$i]);
    $lisPoss[$i] = $pos;

    // 回数ごとの最大長の更新
    if ($pos >= $length) {
        $dps[] = $as[$i];
        $length++;
    } else {
        $dps[$pos] = $as[$i];
    }
}

echo $length, PHP_EOL;



//const mainTessokuA24 = () => {
//	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
//	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
////	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[1].trim().split(" ").map(Number);
////	let as = [];
////	for(let i = 0; i < n; i++) {
////		as.push(stdins[i].trim().split(" "));
////	}
//
//
//	const tails = [];
//	// const dps = [];
//	let len = 0;
//	for(let i = 0; i < n; i++) {
//		let ok = -1;
//		let ng = tails.length;
//		while (ng - ok > 1) {
//			const mid = Math.floor((ok + ng) / 2);
//			if(tails[mid] < as[i]) {
//				ok = mid;
//			} else {
//				ng = mid;
//			}
//		}
//		ok++;
//
//		const pos = ok // 二分探索(tails)
//
//		// dps[i] = pos;
//
//		if(pos >= len) {
//		// if(dps[i] >= len) {
//			len++;
//			tails.push(as[i])
//		} else {
//			tails[pos] = as[i]
//		}
//	}
//
//	console.log(len)
//}
//
//
//mainTessokuA24();
