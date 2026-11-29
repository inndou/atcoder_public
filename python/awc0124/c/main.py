import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    r_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in rang

    r_max = max(r_s)
    # print(r_max)

    if sum(r_s) < m:
        print(-1)
        return

    imos = [0] * (r_max + 1)
    for r in r_s:
        imos[r_max - r] += 1
        imos[r_max] -= 1
    # print(imos)

    cums = [0] * (r_max + 1)
    cums[0] = imos[0]
    for i in range(1, r_max + 1):
        cums[i] = cums[i - 1] + imos[i]

    for i in range(r_max - 1):
        if m - cums[i] >= 0:
            m -= cums[i]
        else:
            print(r_max - i)
            break
    #
    # # ans = 0
    # # for j in range(i, r_max - 1):
    #
    #
    # print(cums)





if __name__ == '__main__':
    main()
