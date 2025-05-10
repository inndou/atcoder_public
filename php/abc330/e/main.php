<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$ixs = [];
$a_dists = [];
$segment_tree = new SegmentTree($n + 1, fn($a, $b) => min($a, $b), 0);
foreach($as as $a) {
    $a_dists[$a] ??= 0;
    $a_dists[$a]++;
    if ($a <= $n) {
        $segment_tree->update($a, 1);
    }
}

while ($stdin = trim(fgets(STDIN))) {
    [$i, $x] = array_map('intval', explode(' ', $stdin));
    $a_pre = $as[$i - 1];

    if ($x === $a_pre) {
        echo $segment_tree->query() . "\n";
        continue;
    }

    $a_dists[$a_pre]--;
    if ($a_pre <= $n && $a_dists[$a_pre] === 0) {
        $segment_tree->update($a_pre, 0);
    }

    $as[$i - 1] = $x;
    $a_cur = $as[$i - 1];
    $a_dists[$a_cur] ??= 0;
    $a_dists[$a_cur]++;
    if ($x <= $n && $a_dists[$x] === 1) {
        $segment_tree->update($x, 1);
    }

    echo $segment_tree->query() . PHP_EOL;
}



















class SegmentTree
{
    private int $_leaf_size;
    private array $_trees;
    /**
     * @var callable
     */
    private $_operation;
    private int $_initail_value;

    /**
     * @param int $n
     * @param callable $operation
     * @param int $initial_value
     */
    public function __construct(int $n, callable $operation, int $initial_value)
    {
        $this->_operation  = $operation;
        $this->_initail_value = $initial_value;

        $this->_leaf_size = 1;
        while ($this->_leaf_size < $n) {
            $this->_leaf_size <<= 1;
        }

        // 完全二分木(1-indexed)
        $tree_size = $this->_leaf_size * 2;
        $this->_trees = array_fill(1,  $tree_size, 0);
    }

    /**
     * @param array $array
     * @param callable $operation
     * @param int $initial_value
     * @return self
     */
    public static function fromArray(array $array, callable $operation, int $initial_value): self
    {
        $segment_tree = new self(count($array), $operation, $initial_value);
        // leaf
        foreach ($array as $key => $value) {
            $segment_tree->_trees[$segment_tree->_leaf_size + $key] = $value;
        }

        // leaf以外
        for ($i = $segment_tree->_leaf_size - 1; $i >= 1; --$i) {
            $segment_tree->_trees[$i] = $operation(
                $segment_tree->_trees[2 * $i],
                $segment_tree->_trees[2 * $i + 1]
            );
        }
        return $segment_tree;
    }

    /**
     * @param int $leaf_pos
     * @param int $value
     * @return void
     */
    public function update(int $leaf_pos, int $value): void
    {
        // 初期値
        $child_pos = $leaf_pos + $this->_leaf_size;
        $this->_trees[$child_pos] = $value;

        $parent_pos = $child_pos;
        while ($parent_pos > 1) {
            // 完全二分木類似(1-indexed)
            $parent_pos = (int)floor($child_pos / 2);

            // 子の値を反映して上昇
            $left_val = $this->_trees[$parent_pos * 2] ?? 0;
            $right_val = $this->_trees[$parent_pos * 2 + 1] ?? 0;
            $this->_trees[$parent_pos] = ($this->_operation)($left_val, $right_val);

            $child_pos = $parent_pos;
        }
    }

    /**
     * [l, r)
     * @param int $leaf_left_pos
     * @param int $leaf_right_pos
     * @return int
     */
    public function query(): int {
        $leaf_root_pos = 1;
        $leaf_pos = $leaf_root_pos;

        while ($leaf_pos < $this->_leaf_size) {
            $leaf_left_pos = $leaf_pos * 2;
            $leaf_right_pos = $leaf_pos * 2 + 1;

            if($this->_trees[$leaf_left_pos] === 0) {
                $leaf_pos = $leaf_left_pos;
            } else {
                $leaf_pos = $leaf_right_pos;
            }
        }

        return $leaf_pos % $this->_leaf_size;
    }
}
