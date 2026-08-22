import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, t = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    dists: dict[int, int] = {}
    for i in range(n):
        s, e = map(int, input().split())
        dists[s] = dists.get(s,0) + 1
        dists[e] = dists.get(e,0) - 1

    dists = dict(sorted(dists.items(), key = lambda x: x[0]))

    valueSumMax = 0
    valueSum = 0
    for key, value in dists.items():
        valueSum += value
        valueSumMax = max(valueSumMax, valueSum)

    print(valueSumMax)



if __name__ == '__main__':
    main()
