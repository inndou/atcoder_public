<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$pqrs = [];
while ($stdin = trim(fgets(STDIN))) {
	$pqrs[] = array_map('intval', explode(' ', $stdin));
}



// 状態を表すクラス
class SearchState
{
    private int $_score = 0;
    private array $_vectors;
    private string $_action_pre = '';
    private int $_position_pre = -1;



    public function getScore(): int
    {
        return $this->_score;
    }

    public function setScore(int $score): void
    {
        $this->_score = $score;
    }

    public function getVectors(): array
    {
        return $this->_vectors;
    }

    public function setVectors(array $vectors): void
    {
        $this->_vectors = $vectors;
    }

    public function getActionPre(): string
    {
        return $this->_action_pre;
    }

    public function setActionPre(string $action_pre): void
    {
        $this->_action_pre = $action_pre;
    }

    public function getPositionPre(): int
    {
        return $this->_position_pre;
    }

    public function setPositionPre(int $position_pre): void
    {
        $this->_position_pre = $position_pre;
    }



    public function __construct(int $n)
    {
        $this->_vectors = array_fill(0, $n, 0);
    }
}

/**
 * ビームサーチを行う
 * @param array $queries
 * @param int $search_state_vector_length  BeamNodeのvectorsのサイズ
 * ex. ルービックキューブの場合など、count($queries)と異なる場合がある
 * @param int $beam_width
 * @return array
 */
function beam_search(array $queries, int $search_state_vector_length, int $beam_width): array
{
    // 初期化
    $query_length = count($queries);
    $beam_nodes = array_fill(0, $query_length + 1, []);
    $beam_nodes[0][0] = new SearchState($search_state_vector_length);

    // クエリ処理
    for ($i = 0; $i < $query_length; $i++) {
        [$p, $q, $r] = $queries[$i];
        $candidates = [];
        foreach ($beam_nodes[$i] as $index => $beam_node) {
            // 操作 A
            $beam_node_a = clone $beam_node;
            $beam_node_a->setActionPre('A');
            $beam_node_a->setPositionPre($index);
            $vectors = $beam_node_a->getVectors();
            $vectors[$p]++;
            $vectors[$q]++;
            $vectors[$r]++;
            $beam_node_a->setVectors($vectors);
            $beam_node_a->setScore(
                $beam_node_a->getScore() + count(array_filter($beam_node_a->getVectors(), fn($v) => $v === 0))
            );

            // 操作 B
            $beam_node_b = clone $beam_node;
            $beam_node_b->setActionPre('B');
            $beam_node_b->setPositionPre($index);
            $vectors = $beam_node_b->getVectors();
            $vectors[$p]--;
            $vectors[$q]--;
            $vectors[$r]--;
            $beam_node_b->setVectors($vectors);
            $beam_node_b->setScore(
                $beam_node_b->getScore() + count(array_filter($beam_node_a->getVectors(), fn($v) => $v === 0))
            );

            $candidates[] = $beam_node_a;
            $candidates[] = $beam_node_b;
        }

        // 並び替え(スコア順)
        usort($candidates, fn($beam_node_1, $beam_node_2) => $beam_node_2->getScore() <=> $beam_node_1->getScore());

        // $beam_widthで切り上げ
        $beam_nodes[$i + 1] = array_slice($candidates, 0, $beam_width);
    }

    // 1位のアクションの復元
    $anss = array_fill(0, $query_length, '');
    $index_cur = 0;
    for ($i = $query_length; $i > 0; $i--) {
        $beam_node = $beam_nodes[$i][$index_cur];
        $anss[$i - 1] = $beam_node->getActionPre();
        $index_cur = $beam_node->getPositionPre();
    }
    return $anss;
}


$beam_node_vector_length = 20;
$beam_width = 1000;
$anss = beam_search($pqrs, $beam_node_vector_length, $beam_width);

foreach ($anss as $ans) {
    echo $ans . PHP_EOL;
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



