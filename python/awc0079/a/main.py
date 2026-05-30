import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    grids = []
    for _ in range(n):
        s = input()
        grids.append(s)

    ys = [1, 0, -1, 0]
    xs = [0, 1, 0, -1]
    for y in range(n):
        for x in range(m):
            if grids[y][x] == ".":
                continue

            server_cnt = 0
            for dir in range(4):
                y_neighbor = y + ys[dir]
                x_neighbor = x + xs[dir]
                if y_neighbor < 0 or n <= y_neighbor or x_neighbor < 0 or m <= x_neighbor:
                    continue
                if grids[y_neighbor][x_neighbor] == "#":
                    server_cnt += 1

            if server_cnt == 0 or server_cnt == 4:
                # print(y, x)
                # print(server_cnt)
                print('No')
                return

    print('Yes')



if __name__ == '__main__':
    main()
