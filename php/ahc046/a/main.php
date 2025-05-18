<?php
// --------------------------------------------------
// A - Skating with Blocks solver with improved Beam Search
// Differential map updates + pruning of unnecessary 'A' actions
// --------------------------------------------------

// 1. 入力読み込み
list($n, $m) = fscanf(STDIN, "%d %d
");
$goals = [];
for ($i = 0; $i < $m; $i++) {
    $line = trim(fgets(STDIN));
    if ($line === '') { $i--; continue; }
    list($y, $x) = array_map('intval', explode(' ', $line));
    $goals[] = [$y, $x];
}

// 2. Action クラス
class Action {
    public string $type; // 'M','S','A'
    public string $dir;  // 'U','D','L','R'

    public function __construct(string $type, string $dir) {
        $this->type = $type;
        $this->dir  = $dir;
    }

    public function __toString(): string {
        return "{$this->type} {$this->dir}\n";
    }
}

// 3. State クラス
class State {
    public int   $y;
    public int   $x;
    public int   $nextGoalIdx;
    public array $mods;
    public array $actions;
    public int   $score;

    public function __construct(int $y, int $x) {
        $this->y           = $y;
        $this->x           = $x;
        $this->nextGoalIdx = 1;
        $this->mods        = [];
        $this->actions     = [];
        $this->score       = 1;
    }

    public function __clone() {
        // 配列のコピーを保証 (copy-on-write)
        $this->mods    = $this->mods;
        $this->actions = $this->actions;
    }

    // 目的地到達チェック & スコア更新
    public function tryVisit(array $goals): void {
        if (
            $this->nextGoalIdx < count($goals)
            && $this->y === $goals[$this->nextGoalIdx][0]
            && $this->x === $goals[$this->nextGoalIdx][1]
        ) {
            $this->nextGoalIdx++;
        }
        $this->score = $this->nextGoalIdx;
    }
}

// 4. ユーティリティ関数
function moveOffset(int $y, int $x, string $dir): array {
    return match ($dir) {
        'U' => [$y - 1, $x],
        'D' => [$y + 1, $x],
        'L' => [$y, $x - 1],
        'R' => [$y, $x + 1],
        default => throw new Exception("Unknown dir: $dir"),
    };
}

define('DIRS', ['U' => [-1,0], 'D' => [1,0], 'L' => [0,-1], 'R' => [0,1]]);
function slidePos(int $y, int $x, string $dir, int $n, array $mods): array {
    [$dy, $dx] = DIRS[$dir];
    $k = 1;
    while (true) {
        $ny = $y + $dy * $k;
        $nx = $x + $dx * $k;
        if (
            $ny < 0 || $ny >= $n
            || $nx < 0 || $nx >= $n
            || isset($mods["$ny:$nx"])
        ) {
            return [$y + $dy * ($k - 1), $x + $dx * ($k - 1)];
        }
        $k++;
    }
}

function isBlocked(int $y, int $x, int $n, array $mods): bool {
    if ($y < 0 || $y >= $n || $x < 0 || $x >= $n) return true;
    return isset($mods["$y:$x"]);
}

// 5. 改良ビームサーチ
function beam_search(int $n, array $goals, int $beamWidth = 1000): array {
    $init = new State($goals[0][0], $goals[0][1]);
    $beam = [$init];
    $T = count($goals);

    while (true) {
        $candidates = [];
        foreach ($beam as $st) {
            // 全目的地到達
            if ($st->nextGoalIdx === $T) {
                return $st->actions;
            }
            foreach (['U','D','L','R'] as $dir) {
                // 移動
                [$my, $mx] = moveOffset($st->y, $st->x, $dir);
                $canM = !isBlocked($my, $mx, $n, $st->mods);
                if ($canM) {
                    $next = clone $st;
                    $next->y = $my;
                    $next->x = $mx;
                    $next->actions[] = new Action('M', $dir);
                    $next->tryVisit($goals);
                    $candidates[] = $next;
                }
                // 滑走
                [$sy, $sx] = slidePos($st->y, $st->x, $dir, $n, $st->mods);
                $canS = ($sy !== $st->y || $sx !== $st->x);
                if ($canS) {
                    $next = clone $st;
                    $next->y = $sy;
                    $next->x = $sx;
                    $next->actions[] = new Action('S', $dir);
                    $next->tryVisit($goals);
                    $candidates[] = $next;
                }
                // ブロック変更 (A) は M/S ができない場合のみ
                if (!$canM && !$canS) {
                    $next = clone $st;
                    [$ty, $tx] = moveOffset($st->y, $st->x, $dir);
                    if ($ty >= 0 && $ty < $n && $tx >= 0 && $tx < $n) {
                        $key = "$ty:$tx";
                        if (isset($next->mods[$key])) {
                            unset($next->mods[$key]);
                        } else {
                            $next->mods[$key] = true;
                        }
                        $next->actions[] = new Action('A', $dir);
                        $next->tryVisit($goals);
                        $candidates[] = $next;
                    }
                }
            }
        }
        // スコア降順ソート & ビーム幅制限
        usort($candidates, fn($a, $b) => $b->score <=> $a->score);
        $beam = array_slice($candidates, 0, $beamWidth);
    }
}

// 6. 実行 & 出力
$actions = beam_search($n, $goals, 1);
foreach ($actions as $act) {
    echo $act;
}
