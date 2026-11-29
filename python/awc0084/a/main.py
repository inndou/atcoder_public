import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    over_cnt = 0
    wls = []
    for i in range(n):
        w, l = map(int, input().split())
        if w > l:
            over_cnt += 1
        wls.append((w, l))

    for i in range(m):
        p, c = map(int, input().split())
        p -= 1
        w, l = wls[p]
        w_next = w + c
        if w <= l < w_next:
            over_cnt += 1
        elif w_next <= l < w:
            over_cnt -= 1
        wls[p] = (w_next, l)

    print(over_cnt)

if __name__ == '__main__':
    main()
