import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    b_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_max = max(a_s)
    a_min = min(a_s)
    b_max = max(b_s)
    b_min = min(b_s)
    # TODO この条件を変える
    if b_max < a_min or a_max < b_min:
        a_mean_floor = sum(a_s) // n
        a_mean_ceil = (sum(a_s) + n - 1) // n

        ans1 = 0
        ans2 = 0
        for a in a_s:
            ans1 += abs(a - a_mean_floor)
            ans2 += abs(a - a_mean_ceil)

        if ans1 > ans2:
            print(ans2)
        else:
            print(ans1)
    else:
        print(-1)


if __name__ == '__main__':
    main()
