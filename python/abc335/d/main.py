import os
import sys


if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    grids: list[list[str]] = [['-1'] * n for _ in range(n)]
    grids[0][0] = '1'
    visited = [[False] * n for _ in range(n)]
    visited[0][0] = True
    dir = 1
    x = y = 0
    y_s = [1, 0, -1, 0]
    x_s = [0, 1, 0, -1]
    num = 1
    while True:
        if y == (n // 2) and x == (n // 2):
            grids[y][x] = 'T'
            break

        # dir 0 ~ 3
        neighbor_y = y + y_s[dir]
        neighbor_x = x + x_s[dir]

        # 範囲外
        if neighbor_y < 0 or neighbor_y >= n or neighbor_x < 0 or neighbor_x >= n:
            dir += 1
            dir %= 4
            continue

        # 探索済み
        if visited[neighbor_y][neighbor_x]:
            dir += 1
            dir %= 4
            continue

        visited[neighbor_y][neighbor_x] = True
        num += 1
        grids[neighbor_y][neighbor_x] = str(num)
        y = neighbor_y
        x = neighbor_x

    for grid_values in grids:
        print(*grid_values)


if __name__ == '__main__':
    main()
