<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$pqrs = [];
while ($stdin = trim(fgets(STDIN))) {
	$pqrs[] = array_map('intval', explode(' ', $stdin));
}



// 盤面の状態を表すクラス
class BeamNode
{
    public $score;
    public $x;
    public $lastmove;
    public $lastpos;

    public function __construct(int $n)
    {
        $this->score = 0;
        $this->x = array_fill(0, $n, 0);
        $this->lastmove = '?';
        $this->lastpos = -1;
    }
}

/**
 * ビームサーチを行う
 * @param int $n 配列長
 * @param int $t 操作回数
 * @return string[]    各手の選択 ('A' or 'B') の配列
 */
function beam_search(int $n, int $t, array $pqrs): array
{
    $beam_width = 10000;
    // ビームの初期化
    $beam_nodes = array_fill(0, $t + 1, []);
    $beam_nodes[0][0] = new BeamNode($n);

    // メインループ
    for ($i = 0; $i < $t; $i++) {
        [$p, $q, $r] = $pqrs[$i];
        $candidates = [];
        foreach ($beam_nodes[$i] as $index => $beam_node) {
            // 操作 A
            $beam_node_a = clone $beam_node;
            $beam_node_a->lastmove = 'A';
            $beam_node_a->lastpos = $index;
            $beam_node_a->x[$p]++;
            $beam_node_a->x[$q]++;
            $beam_node_a->x[$r]++;
            $beam_node_a->score += count(array_filter($beam_node_a->x, fn($v) => $v === 0));

            // 操作 B
            $beam_node_b = clone $beam_node;
            $beam_node_b->lastmove = 'B';
            $beam_node_b->lastpos = $index;
            $beam_node_b->x[$p]--;
            $beam_node_b->x[$q]--;
            $beam_node_b->x[$r]--;
            $beam_node_b->score += count(array_filter($beam_node_b->x, fn($v) => $v === 0));

            $candidates[] = $beam_node_a;
            $candidates[] = $beam_node_b;
        }
        // スコア順にソート(降順)
        usort($candidates, fn($s1, $s2) => $s2->score <=> $s1->score);
        // ビーム幅制限
        $beam_nodes[$i + 1] = array_slice($candidates, 0, $beam_width);
    }

    // 結果の復元
    $current = 0;
    $answer = array_fill(0, $t, '');
    for ($i = $t; $i > 0; $i--) {
        $st = $beam_nodes[$i][$current];
        $answer[$i - 1] = $st->lastmove;
        $current = $st->lastpos;
    }
    return $answer;
}


// 配列長 N=20 と仮定(問題設定に合わせて調整)
$answer = beam_search(20, $t, $pqrs);

// 出力
foreach ($answer as $c) {
    echo $c, "\n";
}





















//$xs = array_fill(0, 20, 0);
//$score_sum = 0;
//foreach ($pqrs as [$p, $q, $r]) {
//    $p--;
//    $q--;
//    $r--;
//
//    $x_copy_as = $xs;
//    $x_copy_bs = $xs;
//
//    $x_copy_as[$p]++;
//    $x_copy_as[$q]++;
//    $x_copy_as[$r]++;
//    $x_copy_a_counts = array_count_values($x_copy_as);
//    $a_score = $x_copy_a_counts[0] ?? 0;
//
//    $x_copy_bs[$p]--;
//    $x_copy_bs[$q]--;
//    $x_copy_bs[$r]--;
//    $x_copy_b_counts = array_count_values($x_copy_bs);
//    $b_score = $x_copy_b_counts[0] ?? 0;
//
//    if($a_score > $b_score) {
//        echo 'A' . PHP_EOL;
//        $xs = $x_copy_as;
//        $score_sum += $a_score;
//    } else {
//        echo 'B' . PHP_EOL;
//        $xs = $x_copy_bs;
//        $score_sum += $b_score;
//    }
//}
//
//echo $score_sum . PHP_EOL;



//$targets = array_fill(0, 20, 0);
//
//class State {
//	public ?bool $score = null;
//	public array $targets = [];
//	public ?string $lasMove = null;
//	public ?int $lastPos = null;
//}
//
//$num_states = [];
//$beams = [];
//$beams[0][0].score = 0; // TODO
//$score = 0; //  TODO
//for($i = 1; $i < $t; $i++) {
//	for($j = 0; $j < $num_states[$i - 1]; $j++) {
//		$state_a = new State();
//	}
//	[$p, $q, $r] = $pqr;
//
//
//	// +-のフラグ
//	if(rand(1, 100) >  50) {
//		$need_plus = true;
//	} else {
//		$need_plus = false;
//	}
//
//	if($need_plus) {
//		$targets[$p - 1]++;
//		$targets[$q - 1]++;
//		$targets[$r - 1]++;
//		echo 'A' . PHP_EOL;
//	} else {
//		$targets[$p - 1]--;
//		$targets[$q - 1]--;
//		$targets[$r - 1]--;
//		echo 'B' . PHP_EOL;
//	}
//
//	$score += calculateScore($targets);
//}
//
//echo $score . PHP_EOL;
//
//
//function calculateScore(array $targets): int {
//	$score = 0;
//	foreach ($targets as $target) {
//		if($target === 0) {
//			$score++;
//		}
//	}
//	return $score;
//}



