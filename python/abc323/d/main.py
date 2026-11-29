import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())

    que = []
    heapq.heapify(que)
    for i in range(n):
        s, c = map(int, input().split())
        heapq.heappush(que, (s, [s, c]))

    ans = 0
    c_coutinue = 0

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    while len(que) > 0:
        _, [s_cur, c_cur] = heapq.heappop(que)
        # print(c_cur)

        while len(que) != 0 and que[0][0] == s_cur:
            _, [s_next, c_next] = heapq.heappop(que)
            c_cur += c_next

        if c_cur // 2 > 0:
            heapq.heappush(que, (s_cur * 2, [s_cur * 2, c_cur // 2])) # 倍
            c_cur %= 2

        ans += c_cur
        if len(que) == 0:
            break
        #
        # # 次の回をチェック
        # s_pre, c_pre = que[0]
        # if s_pre == s_cur: # 同じ(
        #     c_coutinue = c_cur
        # else: # 違う(リセット)
        #     c_coutinue = 0
        #     ans += c_cur

    print(ans)



    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

if __name__ == '__main__':
    main()
