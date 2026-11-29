import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    t = input()
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]


    dps = [[sys.maxsize] * (len(t) + 1) for _ in range(n + 1)]
    dps[0][0] = 0
    # print(dps)
    for i in range(1, n + 1):
        as_s = input().split()
        s_s = as_s[1:]
        for j, value in enumerate(dps[i - 1]):
            if dps[i - 1][j] == sys.maxsize:
                continue

            dps[i][j] = min(dps[i][j], dps[i - 1][j])
            for s in s_s:
                if t[j:j + len(s)] == s:
                    dps[i][j + len(s)] = min(dps[i][j + len(s)], value + 1)

    if dps[n][len(t)] == sys.maxsize:
        print(-1)
    else:
        print(dps[n][len(t)])




# a_s = input().split()


if __name__ == '__main__':
    main()
