import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

def calcArea(cums: list[list[int]], n: int, y: int, x: int)->int:
    area = 0
    y_grid_cnt = y // n
    x_grid_cnt = x // n

    # そのままの部分
    area += cums[n][n] * y_grid_cnt * x_grid_cnt

    # 右余り
    area += cums[n][x % n] * y_grid_cnt

    # 下余り
    area += cums[y % n][n] * x_grid_cnt

    # 右下余り
    area += cums[y % n][x % n]

    return area



def main() -> None:
    # n = int(input())
    n, q = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    grids: list[str] = []
    for i in range(n):
        s = input()
        grids.append(s)

    # 1ブロックの累積和
    cums:list[list[int]] = [[0] * (n + 1) for _ in range(n + 1)]
    for y in range(1, n + 1):
        for x in range(1, n + 1):
            value = 0
            if grids[y - 1][x - 1] == "B":
                value = 1
            cums[y][x] = cums[y - 1][x] + cums[y][x - 1] - cums[y - 1][x - 1] + value

    # 面積の計算
    for i in range(q):
        a, b, c, d = map(int, input().split())
        # a += 1
        # b += 1
        # c += 1
        # d += 1
        area_0 = calcArea(cums, n, a, b)
        area_1 = calcArea(cums, n, a, d + 1)
        area_2 = calcArea(cums, n, c + 1, b)
        area_3 = calcArea(cums, n, c + 1, d + 1)
        # print(area_0, area_1, area_2, area_3)
        print(area_3 - area_1 - area_2 + area_0)

    # print(*cums, sep = "\n")
    # print(grids)

if __name__ == '__main__':
    main()
