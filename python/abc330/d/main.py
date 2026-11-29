import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    grids: list[str] = []
    for i in range(n):
        grids.append(input())

    dists_horizontals: list[int] = [0] * n
    dists_verticals: list[int] = [0] * n
    dist_horizontal_sum = 0
    dist_vertical_sum = 0
    for i in range(n):
        for j in range(n):
            if grids[i][j] == 'o':
                dists_horizontals[i] += 1
                dists_verticals[j] += 1
                dist_horizontal_sum += 1
                dist_vertical_sum += 1

    ans = 0
    for y in range(n): # vertical
        horizontal_sum = 0
        for x in range(n): # horizontal
            if grids[x][y] == 'o': # ひっくり返している
                horizontal_sum += dists_horizontals[x] - 1

        vertical_sum = dists_verticals[y] - 1
        ans += horizontal_sum * vertical_sum

    print(ans)


if __name__ == '__main__':
    main()
