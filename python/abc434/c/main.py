import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    t = int(input())
    for _ in range(t):
        n, h = map(int, input().split())

        tlus = []
        for i in range(n):
            t, l, u = map(int, input().split())
            tlus.append([t, l, u])

        t_pre, l_pre, u_pre = tlus[n - 1]
        for i in range(n - 1)[::-1]:
            t_cur, l_cur, u_cur = tlus[i]
            t_diff = t_pre - t_cur
            range_pre_upper = u_pre + t_diff
            range_pre_low = max(1, l_pre - t_diff)
            range_cur_upper = u_cur
            range_cur_low = max(1, l_cur)

            if range_cur_upper <= range_pre_upper and range_pre_low <= range_cur_low:
                # judge
                pass

        # 開始地点 TODO


if __name__ == '__main__':
    main()
