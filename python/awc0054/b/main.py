import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, W = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    lws = [0, W]
    lw_pairs: list[list[int]] = [[] for i in range(n)]
    for i in range(n):
        l, w = map(int, input().split())
        lws.append(l)
        lws.append(l + w)
        lw_pairs[i] = [l, w]

    lw_uniques = list(set(lws))
    lw_uniques.sort(key=lambda x: x)
    lw_unique_ranks = {}
    for key, value in enumerate(lw_uniques):
        lw_unique_ranks[value] = key
    # print(lw_unique_ranks)
    # print(lw_pairs)

    imos = [0] * len(lw_unique_ranks)
    for l, w in lw_pairs:
        imos[lw_unique_ranks[l]] += 1
        imos[lw_unique_ranks[l + w]] -= 1
    # print(imos)
    cums = [0] * len(lw_unique_ranks)
    cums[0] = imos[0]
    for i in range(1, len(imos)):
        cums[i] = cums[i - 1] + imos[i]

    # print(cums)
    ans = 0
    for i in range(0, len(cums) - 1):
        if cums[i] >= 1:
            ans += lw_uniques[i + 1] - lw_uniques[i]

    print(ans)






if __name__ == '__main__':
    main()



















