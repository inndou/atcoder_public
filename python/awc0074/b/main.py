import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_cums = [0] * (n + 1)
    for i in range(1, n + 1):
        a_cums[i] = a_cums[i - 1] + a_s[i - 1]
    print(a_s)
    print(a_cums)
    a_cum_min = sys.maxsize
    a_cum_max = -sys.maxsize
    for i in range(n + 1):
        a_cum_min = min(a_cum_min, a_cums[i])
        a_cum_max = max(a_cum_max, a_cums[i])
    print(a_cum_min)
    print(a_cum_max)
    print(a_cum_max - a_cum_min)


if __name__ == '__main__':
    main()
