import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    digit = 11

    # base loop の右側のみ判断
    dists = [{} for _ in range(digit)]
    for a in a_s:
        if (a % m) in dists[len(str(a))]:
            dists[len(str(a))][a % m] += 1
        else:
            dists[len(str(a))][a % m] = 1


    # print(dists)
    ans = 0
    for a in a_s:
        # print(a % m) # TODO この部分
        for i in range(digit):
            target = (m - ((a * (10 ** i)) % m)) % m
            # print(i, target)
            if target in dists[i]:
                ans += dists[i][target]

    print(ans)



if __name__ == '__main__':
    main()
