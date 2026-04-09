import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = map(int, input().split())
    #a_s = [input().split() for _ in range(n)]

    a_max = 0
    anss = []
    for i, a in enumerate(a_s):
        if a > a_max:
            anss.append(i + 1)
            a_max = a


    print(*anss)


if __name__ == '__main__':
    main()
