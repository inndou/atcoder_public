import sys

Pos = tuple[int, int]
EMPTY = -1
DO_NOTHING = -1
STATION = 0
RAIL_HORIZONTAL = 1
RAIL_VERTICAL = 2
RAIL_LEFT_DOWN = 3
RAIL_LEFT_UP = 4
RAIL_RIGHT_UP = 5
RAIL_RIGHT_DOWN = 6
COST_STATION = 5000
COST_RAIL = 100


class UnionFind:
    def __init__(self, n: int):
        self.n = n
        self.parents = [-1 for _ in range(n * n)]

    def _find_root(self, idx: int) -> int:
        if self.parents[idx] < 0:
            return idx
        self.parents[idx] = self._find_root(self.parents[idx])
        return self.parents[idx]

    def is_same(self, p: Pos, q: Pos) -> bool:
        p_idx = p[0] * self.n + p[1]
        q_idx = q[0] * self.n + q[1]
        return self._find_root(p_idx) == self._find_root(q_idx)

    def unite(self, p: Pos, q: Pos) -> None:
        p_idx = p[0] * self.n + p[1]
        q_idx = q[0] * self.n + q[1]
        p_root = self._find_root(p_idx)
        q_root = self._find_root(q_idx)
        if p_root != q_root:
            p_size = -self.parents[p_root]
            q_size = -self.parents[q_root]
            if p_size > q_size:
                p_root, q_root = q_root, p_root
            self.parents[q_root] += self.parents[p_root]
            self.parents[p_root] = q_root


# マンハッタン距離
def distance(a: Pos, b: Pos) -> int:
    return abs(a[0] - b[0]) + abs(a[1] - b[1])


class Action:
    def __init__(self, type: int, pos: Pos):
        self.type = type
        self.pos = pos

    def __str__(self):
        if self.type == DO_NOTHING:
            return "-1"
        else:
            return f"{self.type} {self.pos[0]} {self.pos[1]}"


class Result:
    def __init__(self, actions: list[Action], score: int):
        self.actions = actions
        self.score = score

    def __str__(self):
        return "\n".join(map(str, self.actions))


class Field:
    def __init__(self, N: int):
        self.N = N
        self.rail = [[EMPTY] * N for _ in range(N)]
        self.uf = UnionFind(N)

    def build(self, type: int, r: int, c: int) -> None:
        # assert self.rail[r][c] != STATION
        if 1 <= type <= 6:
            # assert self.rail[r][c] == EMPTY
            pass
        self.rail[r][c] = type

        # 隣接する区画と接続
        # 上
        if type in (STATION, RAIL_VERTICAL, RAIL_LEFT_UP, RAIL_RIGHT_UP):
            if r > 0 and self.rail[r - 1][c] in (STATION, RAIL_VERTICAL, RAIL_LEFT_DOWN, RAIL_RIGHT_DOWN):
                self.uf.unite((r, c), (r - 1, c))
        # 下
        if type in (STATION, RAIL_VERTICAL, RAIL_LEFT_DOWN, RAIL_RIGHT_DOWN):
            if r < self.N - 1 and self.rail[r + 1][c] in (STATION, RAIL_VERTICAL, RAIL_LEFT_UP, RAIL_RIGHT_UP):
                self.uf.unite((r, c), (r + 1, c))
        # 左
        if type in (STATION, RAIL_HORIZONTAL, RAIL_LEFT_DOWN, RAIL_LEFT_UP):
            if c > 0 and self.rail[r][c - 1] in (STATION, RAIL_HORIZONTAL, RAIL_RIGHT_DOWN, RAIL_RIGHT_UP):
                self.uf.unite((r, c), (r, c - 1))
        # 右
        if type in (STATION, RAIL_HORIZONTAL, RAIL_RIGHT_DOWN, RAIL_RIGHT_UP):
            if c < self.N - 1 and self.rail[r][c + 1] in (STATION, RAIL_HORIZONTAL, RAIL_LEFT_DOWN, RAIL_LEFT_UP):
                self.uf.unite((r, c), (r, c + 1))

    def is_connected(self, s: Pos, t: Pos) -> bool:
        assert distance(s, t) > 4  # 前提条件
        stations0 = self.collect_stations(s)
        stations1 = self.collect_stations(t)
        for station0 in stations0:
            for station1 in stations1:
                if self.uf.is_same(station0, station1):
                    return True
        return False

    def collect_stations(self, pos: Pos) -> list[Pos]:
        stations = []
        for dr in range(-2, 3):
            for dc in range(-2, 3):
                if abs(dr) + abs(dc) > 2:
                    continue
                r = pos[0] + dr
                c = pos[1] + dc
                if 0 <= r < self.N and 0 <= c < self.N and self.rail[r][c] == STATION:
                    stations.append((r, c))
        return stations


class Solver:
    def __init__(self, N: int, M: int, K: int, T: int, homes: list[Pos], workplaces: list[Pos]):
        self.n = N
        self.person_number = M
        self.budget = K
        self.tern_max = T
        self.homes = homes
        self.workplaces = workplaces
        self.field = Field(N)
        self.money = K
        self.actions = []

    def calc_income(self) -> int:
        income = 0
        for i in range(self.person_number):
            if self.field.is_connected(self.homes[i], self.workplaces[i]):
                # マンハッタン距離
                income += distance(self.homes[i], self.workplaces[i])
        return income

    def build_rail(self, type: int, r: int, c: int) -> None:
        self.field.build(type, r, c)
        self.money -= COST_RAIL
        self.actions.append(Action(type, (r, c)))

    def build_station(self, r: int, c: int) -> None:
        self.field.build(STATION, r, c)
        self.money -= COST_STATION
        self.actions.append(Action(STATION, (r, c)))

    def build_nothing(self) -> None:
        self.actions.append(Action(DO_NOTHING, (0, 0)))

    def solve(self) -> Result:
        # 接続する人を見つける
        # import pydevd_pycharm
        # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

        is_first_time = True
        self.money = self.budget

        count = 0
        while True:
            # 駅2つと線路を置ける数
            rail_max_from_money = (self.money - COST_STATION * 2) // COST_RAIL

            rail_max_from_dist = -sys.maxsize
            person_max_idx = 0
            for i in range(self.person_number):
                rail = distance(self.homes[i], self.workplaces[i])
                if rail > rail_max_from_dist and rail <= rail_max_from_money:
                    rail_max_from_dist = rail
                    person_max_idx = i

            person_idx = person_max_idx

            # 駅の配置
            self.build_station(*self.homes[person_idx])
            self.build_station(*self.workplaces[person_idx])

            # 線路を配置
            r0, c0 = self.homes[person_idx]
            r1, c1 = self.workplaces[person_idx]
            # r0 -> r1
            if r0 < r1:
                for r in range(r0 + 1, r1):
                    self.build_rail(RAIL_VERTICAL, r, c0)
                if c0 < c1:
                    self.build_rail(RAIL_RIGHT_UP, r1, c0)
                elif c0 > c1:
                    self.build_rail(RAIL_LEFT_UP, r1, c0)
            elif r0 > r1:
                for r in range(r0 - 1, r1, -1):
                    self.build_rail(RAIL_VERTICAL, r, c0)
                if c0 < c1:
                    self.build_rail(RAIL_RIGHT_DOWN, r1, c0)
                elif c0 > c1:
                    self.build_rail(RAIL_LEFT_DOWN, r1, c0)
            # c0 -> c1
            if c0 < c1:
                for c in range(c0 + 1, c1):
                    self.build_rail(RAIL_HORIZONTAL, r1, c)
            elif c0 > c1:
                for c in range(c0 - 1, c1, -1):
                    self.build_rail(RAIL_HORIZONTAL, r1, c)

            income = self.calc_income()
            self.money += income
            count += 1
            if count > 0:
                break

        # 待機
        while len(self.actions) < self.tern_max:
            self.build_nothing()
            self.money += income

        return Result(self.actions, self.money)


def main():
    N, M, K, T = map(int, input().split()) # M: 人数, K: 予算, T: ターン数
    homes = []
    workplaces = []
    for _ in range(M):
        r0, c0, r1, c1 = map(int, input().split()) # 0: home, 1: woekplace
        homes.append((r0, c0))
        workplaces.append((r1, c1))

    solver = Solver(N, M, K, T, homes, workplaces)
    result = solver.solve()
    print(result)
    # print(f"score={result.score}", file=sys.stderr)


if __name__ == "__main__":
    main()
