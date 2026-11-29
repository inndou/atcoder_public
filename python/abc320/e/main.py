import heapq
import os
import sys
from collections import deque

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    main_que = []
    heapq.heapify(main_que)
    for member in range(n):
        heapq.heappush(main_que, (member, member))

    # for i in range(n):
    #     print(main_que.popleft())

    span_que = []
    heapq.heapify(span_que)

    twss = []
    for i in range(m):
        time, worth, span = map(int, input().split())
        twss.append((time, worth, span))

    worths = [0] * n
    for time, worth, span in twss:
        # 現在時までのmemberを復帰
        while len(span_que) > 0 and span_que[0][0] <= time:
            _, member = heapq.heappop(span_que)
            heapq.heappush(main_que, (member, member))

        if len(main_que) == 0:
            continue
        else:
            _, member = heapq.heappop(main_que)
            worths[member] += worth
            heapq.heappush(span_que, ((time + span), member))

    for worth in worths:
        print(worth)

if __name__ == '__main__':
    main()
