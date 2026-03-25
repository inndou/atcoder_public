import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    main_que = []
    for i in range(m):
        l, r = map(int, input().split())
        heapq.heappush(main_que, (l, r))

    sub_que = []
    for i in range(1, n + 1):
        while len(main_que) > 0 and main_que[0][0] <= i:
            l, r = heapq.heappop(main_que)
            heapq.heappush(sub_que, (r, l))

        if len(sub_que) > 0:
            if sub_que[0][0] < i:
                print('No')
                return
            heapq.heappop(sub_que)

    if len(main_que) > 0 or len(sub_que) > 0:
        print('No')
        return

    print('Yes')

if __name__ == '__main__':
    main()
