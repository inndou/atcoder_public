<?php


/**
 * AHC068 A - Rectangle Swap
 *
 * 最初に、サンプリングした合法な大型長方形のうち全カードのマンハッタン
 * 距離和を大きく減らすものを適用する。その後、全域木の葉からカードを運ぶ
 * 完成保証付き解法を実行し、実際の操作数が少ない方を出力する。
 *
 * マクロ交換 0 回の従来解も比較対象なので、改良前より悪化しない。従来解は
 * 未確定頂点を常に連結に保ち、最大操作数も 399+...+1=79800 回である。
 */

/** @return array{0: array<int, int>, 1: array<int, int>} */
function bfsAll(int $start, array $graph): array
{
    $vertexCount = count($graph);
    $distance = array_fill(0, $vertexCount, -1);
    $parent = array_fill(0, $vertexCount, -1);
    $queue = [$start];
    $head = 0;
    $distance[$start] = 0;
    $parent[$start] = $start;

    while ($head < count($queue)) {
        $vertex = $queue[$head++];
        foreach ($graph[$vertex] as $next) {
            if ($distance[$next] !== -1) {
                continue;
            }
            $distance[$next] = $distance[$vertex] + 1;
            $parent[$next] = $vertex;
            $queue[] = $next;
        }
    }

    return [$distance, $parent];
}

/** @param array<int, int> $distance */
function farthestVertex(array $distance): int
{
    $bestVertex = 0;
    $bestDistance = -1;
    foreach ($distance as $vertex => $value) {
        if ($value > $bestDistance) {
            $bestDistance = $value;
            $bestVertex = $vertex;
        }
    }
    return $bestVertex;
}

/**
 * 現在 active な頂点だけを通る最短路を返す。
 *
 * @param array<int, array<int, int>> $graph
 * @param array<int, bool> $active
 * @return array<int, int>
 */
function shortestActivePath(int $start, int $goal, array $graph, array $active): array
{
    if ($start === $goal) {
        return [$start];
    }

    $vertexCount = count($graph);
    $previous = array_fill(0, $vertexCount, -1);
    $queue = [$start];
    $head = 0;
    $previous[$start] = $start;

    while ($head < count($queue) && $previous[$goal] === -1) {
        $vertex = $queue[$head++];
        foreach ($graph[$vertex] as $next) {
            if (!$active[$next] || $previous[$next] !== -1) {
                continue;
            }
            $previous[$next] = $vertex;
            $queue[] = $next;
            if ($next === $goal) {
                break;
            }
        }
    }

    // active な頂点は全域木の連結な部分木なので、ここには到達しない。
    if ($previous[$goal] === -1) {
        throw new RuntimeException('No path in the active graph.');
    }

    $path = [];
    for ($vertex = $goal; $vertex !== $start; $vertex = $previous[$vertex]) {
        $path[] = $vertex;
    }
    $path[] = $start;

    return array_reverse($path);
}

/**
 * 全域木の葉から順にカードを固定する、完成保証付きのフォールバック解。
 *
 * @param array<int, array<int, int>> $graph
 * @param array<int, int> $treeParent
 * @param array<int, int> $depth
 * @param array<int, int> $initialBoard
 * @param array<int, int> $initialPosition
 * @return array<int, string>
 */
function solveByLeaves(
    int $n,
    int $root,
    array $graph,
    array $treeParent,
    array $depth,
    array $initialBoard,
    array $initialPosition,
    callable $treeDistance,
): array {
    $cellCount = $n * $n;
    $board = $initialBoard;
    $position = $initialPosition;
    $childCount = array_fill(0, $cellCount, 0);
    for ($vertex = 0; $vertex < $cellCount; ++$vertex) {
        if ($vertex !== $root) {
            ++$childCount[$treeParent[$vertex]];
        }
    }

    $active = array_fill(0, $cellCount, true);
    $operations = [];

    for ($fixedCount = 0; $fixedCount + 1 < $cellCount; ++$fixedCount) {
        $chosenLeaf = -1;
        $bestEstimate = PHP_INT_MAX;

        for ($vertex = 0; $vertex < $cellCount; ++$vertex) {
            if (!$active[$vertex] || $vertex === $root || $childCount[$vertex] !== 0) {
                continue;
            }
            $estimate = $treeDistance($vertex, $position[$vertex]);
            if ($estimate < $bestEstimate
                || ($estimate === $bestEstimate
                    && ($chosenLeaf === -1 || $depth[$vertex] > $depth[$chosenLeaf]))) {
                $bestEstimate = $estimate;
                $chosenLeaf = $vertex;
            }
        }

        if ($chosenLeaf === -1) {
            throw new RuntimeException('No leaf found.');
        }

        $path = shortestActivePath($position[$chosenLeaf], $chosenLeaf, $graph, $active);
        $pathLength = count($path);
        for ($pathIndex = 0; $pathIndex + 1 < $pathLength; ++$pathIndex) {
            $from = $path[$pathIndex];
            $to = $path[$pathIndex + 1];
            $fromRow = intdiv($from, $n);
            $fromColumn = $from % $n;
            $toRow = intdiv($to, $n);
            $toColumn = $to % $n;

            if ($fromRow !== $toRow) {
                $operations[] = 'V ' . min($fromRow, $toRow) . ' ' . $fromColumn . ' 2 1';
            } else {
                $operations[] = 'H ' . $fromRow . ' ' . min($fromColumn, $toColumn) . ' 1 2';
            }

            $fromCard = $board[$from];
            $toCard = $board[$to];
            $board[$from] = $toCard;
            $board[$to] = $fromCard;
            $position[$fromCard] = $to;
            $position[$toCard] = $from;
        }

        $active[$chosenLeaf] = false;
        --$childCount[$treeParent[$chosenLeaf]];
    }

    return $operations;
}

/** @return array<int, array<int, int>> */
function buildWallPrefix(array $walls, int $n): array
{
    $prefix = array_fill(0, $n + 1, array_fill(0, $n + 1, 0));
    for ($row = 0; $row < $n; ++$row) {
        for ($column = 0; $column < $n; ++$column) {
            $wall = isset($walls[$row][$column]) && $walls[$row][$column] === '1' ? 1 : 0;
            $prefix[$row + 1][$column + 1] = $prefix[$row][$column + 1]
                + $prefix[$row + 1][$column] - $prefix[$row][$column] + $wall;
        }
    }
    return $prefix;
}

/** 半開区間 [top,bottom) x [left,right) の壁数。 */
function rectangleSum(array $prefix, int $top, int $left, int $bottom, int $right): int
{
    if ($top >= $bottom || $left >= $right) {
        return 0;
    }
    return $prefix[$bottom][$right] - $prefix[$top][$right]
        - $prefix[$bottom][$left] + $prefix[$top][$left];
}

/**
 * 長方形交換による「全カードの目的地までの距離和」の減少量。
 * candidate = [0(V)/1(H), r, c, h, w]
 *
 * @param array<int, int> $candidate
 * @param array<int, int> $board
 */
function macroGain(array $candidate, array $board, int $n): int
{
    [$direction, $row, $column, $height, $width] = $candidate;
    $gain = 0;

    if ($direction === 0) {
        $half = intdiv($height, 2);
        for ($x = 0; $x < $half; ++$x) {
            $topBase = ($row + $x) * $n + $column;
            $bottomBase = ($row + $half + $x) * $n + $column;
            for ($y = 0; $y < $width; ++$y) {
                $first = $topBase + $y;
                $second = $bottomBase + $y;
                $firstCard = $board[$first];
                $secondCard = $board[$second];
                $firstGoalRow = intdiv($firstCard, $n);
                $firstGoalColumn = $firstCard % $n;
                $secondGoalRow = intdiv($secondCard, $n);
                $secondGoalColumn = $secondCard % $n;
                $firstRow = intdiv($first, $n);
                $firstColumn = $first % $n;
                $secondRow = intdiv($second, $n);
                $secondColumn = $second % $n;
                $gain += abs($firstRow - $firstGoalRow) + abs($firstColumn - $firstGoalColumn)
                    + abs($secondRow - $secondGoalRow) + abs($secondColumn - $secondGoalColumn)
                    - abs($secondRow - $firstGoalRow) - abs($secondColumn - $firstGoalColumn)
                    - abs($firstRow - $secondGoalRow) - abs($firstColumn - $secondGoalColumn);
            }
        }
    } else {
        $half = intdiv($width, 2);
        for ($x = 0; $x < $height; ++$x) {
            $leftBase = ($row + $x) * $n + $column;
            for ($y = 0; $y < $half; ++$y) {
                $first = $leftBase + $y;
                $second = $leftBase + $half + $y;
                $firstCard = $board[$first];
                $secondCard = $board[$second];
                $firstGoalRow = intdiv($firstCard, $n);
                $firstGoalColumn = $firstCard % $n;
                $secondGoalRow = intdiv($secondCard, $n);
                $secondGoalColumn = $secondCard % $n;
                $firstRow = intdiv($first, $n);
                $firstColumn = $first % $n;
                $secondRow = intdiv($second, $n);
                $secondColumn = $second % $n;
                $gain += abs($firstRow - $firstGoalRow) + abs($firstColumn - $firstGoalColumn)
                    + abs($secondRow - $secondGoalRow) + abs($secondColumn - $secondGoalColumn)
                    - abs($secondRow - $firstGoalRow) - abs($secondColumn - $firstGoalColumn)
                    - abs($firstRow - $secondGoalRow) - abs($firstColumn - $secondGoalColumn);
            }
        }
    }

    return $gain;
}

/**
 * 長方形交換を盤面へ適用し、出力用文字列を返す。
 *
 * @param array<int, int> $candidate
 * @param array<int, int> $board
 * @param array<int, int> $position
 */
function applyMacro(array $candidate, array &$board, array &$position, int $n): string
{
    [$direction, $row, $column, $height, $width] = $candidate;
    if ($direction === 0) {
        $half = intdiv($height, 2);
        for ($x = 0; $x < $half; ++$x) {
            for ($y = 0; $y < $width; ++$y) {
                $first = ($row + $x) * $n + $column + $y;
                $second = ($row + $half + $x) * $n + $column + $y;
                $firstCard = $board[$first];
                $secondCard = $board[$second];
                $board[$first] = $secondCard;
                $board[$second] = $firstCard;
                $position[$firstCard] = $second;
                $position[$secondCard] = $first;
            }
        }
        return "V $row $column $height $width";
    }

    $half = intdiv($width, 2);
    for ($x = 0; $x < $height; ++$x) {
        for ($y = 0; $y < $half; ++$y) {
            $first = ($row + $x) * $n + $column + $y;
            $second = ($row + $x) * $n + $column + $half + $y;
            $firstCard = $board[$first];
            $secondCard = $board[$second];
            $board[$first] = $secondCard;
            $board[$second] = $firstCard;
            $position[$firstCard] = $second;
            $position[$secondCard] = $first;
        }
    }
    return "H $row $column $height $width";
}

$tokens = preg_split('/\s+/', trim(stream_get_contents(STDIN)));
$index = 0;
$n = intval($tokens[$index++]);
$cellCount = $n * $n;

$board = [];
$position = array_fill(0, $cellCount, -1);
for ($cell = 0; $cell < $cellCount; ++$cell) {
    $card = intval($tokens[$index++]);
    $board[$cell] = $card;
    $position[$card] = $cell;
}

$verticalWalls = [];
for ($row = 0; $row < $n; ++$row) {
    $verticalWalls[$row] = $tokens[$index++];
}
$horizontalWalls = [];
for ($row = 0; $row + 1 < $n; ++$row) {
    $horizontalWalls[$row] = $tokens[$index++];
}

// 壁のない隣接マスを辺とするグラフを構築する。
$graph = array_fill(0, $cellCount, []);
for ($row = 0; $row < $n; ++$row) {
    for ($column = 0; $column < $n; ++$column) {
        $vertex = $row * $n + $column;
        if ($column + 1 < $n && $verticalWalls[$row][$column] === '0') {
            $right = $vertex + 1;
            $graph[$vertex][] = $right;
            $graph[$right][] = $vertex;
        }
        if ($row + 1 < $n && $horizontalWalls[$row][$column] === '0') {
            $down = $vertex + $n;
            $graph[$vertex][] = $down;
            $graph[$down][] = $vertex;
        }
    }
}

// 直径の近似パスの中央を根にして、全域木の高さを小さくする。
[$distanceFromZero] = bfsAll(0, $graph);
$diameterStart = farthestVertex($distanceFromZero);
[$distanceFromStart, $parentFromStart] = bfsAll($diameterStart, $graph);
$diameterEnd = farthestVertex($distanceFromStart);
$root = $diameterEnd;
for ($step = 0, $half = intdiv($distanceFromStart[$diameterEnd], 2); $step < $half; ++$step) {
    $root = $parentFromStart[$root];
}

// root を根とする BFS 全域木。
[$depth, $treeParent] = bfsAll($root, $graph);

// 木上距離を高速に求めるための binary lifting table。
$log = 1;
while ((1 << $log) <= $cellCount) {
    ++$log;
}
$up = array_fill(0, $log, array_fill(0, $cellCount, $root));
for ($vertex = 0; $vertex < $cellCount; ++$vertex) {
    $up[0][$vertex] = $treeParent[$vertex];
}
for ($level = 1; $level < $log; ++$level) {
    for ($vertex = 0; $vertex < $cellCount; ++$vertex) {
        $up[$level][$vertex] = $up[$level - 1][$up[$level - 1][$vertex]];
    }
}

$treeDistance = static function (int $first, int $second) use ($depth, $up, $log): int {
    $originalFirst = $first;
    $originalSecond = $second;
    if ($depth[$first] < $depth[$second]) {
        [$first, $second] = [$second, $first];
    }

    $difference = $depth[$first] - $depth[$second];
    for ($level = 0; $level < $log; ++$level) {
        if (($difference & (1 << $level)) !== 0) {
            $first = $up[$level][$first];
        }
    }

    if ($first === $second) {
        $lca = $first;
    } else {
        for ($level = $log - 1; $level >= 0; --$level) {
            if ($up[$level][$first] !== $up[$level][$second]) {
                $first = $up[$level][$first];
                $second = $up[$level][$second];
            }
        }
        $lca = $up[0][$first];
    }

    return $depth[$originalFirst] + $depth[$originalSecond] - 2 * $depth[$lca];
};

// 壁を 2 次元累積和にし、サンプリングした長方形を O(1) で検査する。
$verticalWallPrefix = buildWallPrefix($verticalWalls, $n);
$horizontalWallPrefix = buildWallPrefix($horizontalWalls, $n);

// 入力によらず固定回数だけ候補を調べる。全候補列挙による RE/TLE を避ける。
$macroBoard = $board;
$macroPosition = $position;
$macroOperations = [];
$maxMacroOperations = 0; // PHP 8.4 / 2 秒制限では確実解を優先する。
$samplesPerTurn = 600;
mt_srand(680000 + $board[0]);

for ($macroTurn = 0; $macroTurn < $maxMacroOperations; ++$macroTurn) {
    $bestGain = 2; // 距離和 2 以下の改善では、1 操作を使う価値が薄い。
    $bestCandidate = null;

    for ($sample = 0; $sample < $samplesPerTurn; ++$sample) {
        $direction = mt_rand(0, 1);
        if ($direction === 0) {
            $height = 2 * mt_rand(1, intdiv($n, 2));
            $width = mt_rand(1, $n);
        } else {
            $height = mt_rand(1, $n);
            $width = 2 * mt_rand(1, intdiv($n, 2));
        }
        if ($height * $width < 4) {
            continue;
        }
        $row = mt_rand(0, $n - $height);
        $column = mt_rand(0, $n - $width);

        if (rectangleSum(
            $verticalWallPrefix,
            $row,
            $column,
            $row + $height,
            $column + $width - 1,
        ) !== 0) {
            continue;
        }
        if (rectangleSum(
            $horizontalWallPrefix,
            $row,
            $column,
            $row + $height - 1,
            $column + $width,
        ) !== 0) {
            continue;
        }

        $candidate = [$direction, $row, $column, $height, $width];
        $gain = macroGain($candidate, $macroBoard, $n);
        if ($gain > $bestGain) {
            $bestGain = $gain;
            $bestCandidate = $candidate;
        }
    }

    if ($bestCandidate === null) {
        break;
    }
    $macroOperations[] = applyMacro($bestCandidate, $macroBoard, $macroPosition, $n);
}

// 従来状態とマクロ適用後だけを比較する。確実解の反復実行を 2 回に抑える。
$checkpoints = [[
    'board' => $board,
    'position' => $position,
    'operations' => [],
]];
if ($macroOperations !== []) {
    $checkpoints[] = [
        'board' => $macroBoard,
        'position' => $macroPosition,
        'operations' => $macroOperations,
    ];
}

// マクロ 0 回を含む各案を確実解で完成させ、最短の出力だけを採用する。
$operations = [];
$bestOperationCount = PHP_INT_MAX;
foreach ($checkpoints as $checkpoint) {
    $leafOperations = solveByLeaves(
        $n,
        $root,
        $graph,
        $treeParent,
        $depth,
        $checkpoint['board'],
        $checkpoint['position'],
        $treeDistance,
    );
    $candidateOperationCount = count($checkpoint['operations']) + count($leafOperations);
    if ($candidateOperationCount < $bestOperationCount) {
        $bestOperationCount = $candidateOperationCount;
        $operations = array_merge($checkpoint['operations'], $leafOperations);
    }
}

if (count($operations) > 100000) {
    throw new RuntimeException('Operation limit exceeded.');
}

echo implode("\n", $operations);
if ($operations !== []) {
    echo "\n";
}
