import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    vcts: list[tuple[int, int, list[int]]] = []
    for i in range(n):
        v, c, *ts = map(int, input().split())
        vcts.append((v, c, ts))

    vcts.sort(key=lambda x: -x[0])
    vct_selected = vcts[:k]
    # print(vct_selected)
    dists: dict[int, int] = {}
    for v, c, ts in vct_selected:
        for i in ts:
           if i in dists:
               dists[i] += 1
           else:
               dists[i] = 1

    ans = 0
    for key, value in dists.items():
        if value >= k:
            ans += 1

    print(ans)


if __name__ == '__main__':
    main()
