import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    que = []
    heapq.heappush(que, (-n, (n, 1)))

    ans = 0
    while len(que) > 0:
        _, priority_cnt = heapq.heappop(que)
        priority, cnt = priority_cnt
        while len(que) > 0 and que[0][1][0] == priority:
            _, priority_cnt_tmp = heapq.heappop(que)
            _, cnt_tmp = priority_cnt_tmp
            cnt += cnt_tmp

        if priority == 1:
            continue

        ans += priority * cnt
        priority0 = priority // 2
        heapq.heappush(que, (-priority0, (priority0, cnt)))
        priority1 = -((-priority) // 2)
        heapq.heappush(que, (-priority1, (priority1, cnt)))

    print(ans)


if __name__ == '__main__':
    main()
