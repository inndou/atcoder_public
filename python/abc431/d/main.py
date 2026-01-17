import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    whbs = []

    w_sum = 0
    for i in range(n):
        w, h, b = map(int, input().split())
        whbs.append((w, h, b))
        w_sum += w

    dp_curs = {} # (h)w +, h or b
    dp_nexts = {}
    dp_curs[0] = 0
    for i in range(n):
        dp_nexts = {}
        w_cur, h_cur, b_cur = whbs[i]
        for w_pre, point_pre  in dp_curs.items():
            # 頭追加
            if w_pre + w_cur > w_sum // 2:
                pass
            else:
                if w_pre + w_cur in dp_nexts:
                    dp_nexts[w_pre + w_cur] = max(dp_nexts[w_pre + w_cur], point_pre + h_cur)
                else:
                    dp_nexts[w_pre + w_cur] = point_pre + h_cur

            # 体追加
            if w_pre in dp_nexts:
                dp_nexts[w_pre] = max(dp_nexts[w_pre], point_pre + b_cur)
            else:
                dp_nexts[w_pre] = point_pre + b_cur

        dp_curs = dp_nexts.copy()

    ans = -sys.maxsize
    for w, point in dp_nexts.items():
        ans = max(ans, point)

    print(ans)

if __name__ == '__main__':
    main()
