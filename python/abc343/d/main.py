import os
import sys
from collections import defaultdict

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, t = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    scores = [0] * n
    dists = {0: n}
    for i in range(t):
        a, b = map(int, input().split())
        a -= 1
        score_pre = scores[a]
        scores[a] += b
        score_cur = scores[a]
        if score_pre in dists:
            dists[score_pre] -= 1
            if dists[score_pre] == 0:
                del(dists[score_pre])

        if score_cur in dists:
            dists[score_cur] += 1
        else:
            dists[score_cur] = 1

        print(len(dists))


if __name__ == '__main__':
    main()
