import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, s = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    dps = {}
    dps[0] = 0
    for i in range(1, n + 1):
        a = a_s[i - 1]
        dp_nexts = dps.copy()
        for j, cnt in dps.items():
            if j + a <= s:
                if j + a in dp_nexts:
                    dp_nexts[j + a] = min(dp_nexts[j + a], cnt + 1)
                else:
                    dp_nexts[j + a] = cnt + 1

            if j in dp_nexts:
                dp_nexts[j] = min(dp_nexts[j], cnt)
            else:
                dp_nexts[j] = cnt

        dps = dp_nexts.copy()

    if s in dps:
        print(dps[s])
    else:
        print(-1)




if __name__ == '__main__':
    main()
