import os
import sys
from bisect import bisect_left, bisect_right

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    s_s = list(map(int, input().split()))
    t_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    t_s.sort()
    dists: dict[int, int] = {}
    for t in t_s:
        dists[t] = dists.get(t, 0) + 1
    print(dists)
    targets = list(dists.items())
    ans = bisect_left(targets, 2, key=lambda x: x[0])
    print(targets[ans])


if __name__ == '__main__':
    main()
