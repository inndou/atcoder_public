import os
import sys
from collections import deque

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    grids:list[list[str]] = []
    starts = (-1, -1)
    for i in range(n):
        s_s = input()
        grids.append([*s_s])
        for j in range(len(s_s)):
            if s_s[j] == "S":
                starts = (i, j)

    # que: list[tuple[int, int]] = deque()
    que: deque[tuple[int, int]] = deque()
    que.append(starts)
    dists = [[-1] * n for _ in range(n)]
    dists[starts[0]][starts[1]] = 0
    ys = [-1, 0, 1, 0]
    xs = [0, 1, 0, -1]
    while que:
        y, x = que.popleft()
        dist = dists[y][x]

        if grids[y][x] == "G":
            print(dist + 1)
            # print(dists)
            return

        for dir in range(4):
            neighbor_y = y + ys[dir]
            neighbor_x = x + xs[dir]

            # 範囲外
            if neighbor_y < 0 or neighbor_y >= n or neighbor_x < 0 or neighbor_x >= n:
                continue

            # 障害物
            if grids[neighbor_y][neighbor_x] == "#":
                continue

            # 探索済み
            if dists[neighbor_y][neighbor_x] != -1:
                continue

            dists[neighbor_y][neighbor_x] = dist + 1
            que.append((neighbor_y, neighbor_x))



if __name__ == '__main__':
    main()
