import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    t_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    scs = {}
    for i in range(m):
        s, c = map(int, input().split())
        s -= 1
        if s in scs:
            scs[s] = min(scs[s], c)
        else:
            scs[s] = c

    ans = 0
    for t in t_s:
        t -= 1
        if t in scs:
            ans += scs[t]
        else:
            print(-1)
            return

    print(ans)

if __name__ == '__main__':
    main()





























