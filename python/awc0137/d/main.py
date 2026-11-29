import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    h, w, n = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    # grids = [[False] * w for _ in range(h)]
    # print(grids)
    lines = {}
    for i in range(n):
        r, c = map(int, input().split())
        lines[r - c] = True
        # grids[r - 1][c - 1] = True
    print(len(lines))



if __name__ == '__main__':
    main()
