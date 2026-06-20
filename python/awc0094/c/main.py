import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    #n, m = map(int, input().split())
    x_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    print((max(x_s) - min(x_s)) * 2)


if __name__ == '__main__':
    main()
