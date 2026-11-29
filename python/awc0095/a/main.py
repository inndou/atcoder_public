import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    anss = [0] * n
    for i in range(m):
        p, c, k, *b_s = map(int, input().split())
        p -= 1
        anss[p] += c
        for i in range(k):
            b = b_s[i] - 1
            anss[b] -= c // k
    print(*anss, sep="\n")

if __name__ == '__main__':
    main()
