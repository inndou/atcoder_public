import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    a_s = map(int, input().split())


    for start in range(n):
        sum = 0
        for length in range(m):
            sum += a_s[start + length]



if __name__ == '__main__':
    main()
