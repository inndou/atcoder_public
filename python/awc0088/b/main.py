import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    t_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]
    t_s.sort()

    t_first = None
    ans = 0
    for index, t_cur in enumerate(t_s):
        if index == 0:
            t_first = t_cur
            ans += 1
            continue

        if t_cur - t_first <= k:
            pass
        else:
            t_first = t_cur
            ans += 1

    print(ans)






if __name__ == '__main__':
    main()
