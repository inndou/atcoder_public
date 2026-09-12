import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    imos = [0] * (n + 1)
    for i in range(m):
        l, r = map(int, input().split())
        l -= 1
        r -= 1
        imos[l] += 1
        imos[r + 1] -= 1

    cums = [0] * (n + 1)
    for i in range(1, n + 1):
        cums[i] = cums[i - 1] + imos[i - 1]

    ans = 0
    for i in range(n):
        a_s[i] += cums[i + 1]
        # print(a_s[i])
        ans += 1 if a_s[i] >= k else 0

    # print(a_s)
    print(ans)



if __name__ == '__main__':
    main()
