import os
import sys
from math import factorial

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, d = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    dps = []
    for i in range(n):
        n, d = map(int, input().split())


if __name__ == '__main__':
    main()
