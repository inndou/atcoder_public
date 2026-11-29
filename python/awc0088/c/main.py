import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    imos = [0] * (n + 2)
    for i in range(m):
        l, r = map(int, input().split())
        # l -= 1
        # r -= 1
        imos[l] += 1
        imos[r + 1] -= 1
    # print(imos)
    cums = [0] * (n + 1)
    for i in range(1, n + 1):
        cums[i] = cums[i - 1] + imos[i]
    ans = 0
    for i in range(1, n + 1):
        if cums[i] > 0:
            ans += a_s[i - 1]
    print(ans)






if __name__ == '__main__':
    main()
