import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    m, s = map(int, input().split())
    b_s = list(map(int, input().split()))
    q = s // m
    r = s % m
    for i in range(m):
        b_s[i] += q
        if i < r:
            b_s[i] += 1

    # print(b_s)
    cums = [0] * (m + 1)
    for i in range(1, m + 1):
        cums[i] = cums[i - 1] + b_s[i - 1]

    # print(cums)

    n = int(input())
    for i in range(n):
        l, r = map(int, input().split())
        print(cums[r] - cums[l - 1])



    #a_s = [input().split() for _ in range(n)]

if __name__ == '__main__':
    main()
