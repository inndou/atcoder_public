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

    main_que = []
    heapq.heapify(main_que)
    waiting_que = []
    heapq.heapify(waiting_que)

    for _ in range(n):
        t, d = map(int, input().split(" "))
        heapq.heappush(waiting_que, (t, [t, d]))

    # while len(waiting_que) > 0:
    #     print(heapq.heappop(waiting_que))

    ans = 0
    main_time = 1
    while len(main_que) > 0 or len(waiting_que) > 0:
        if len(main_que) == 0 or (len(waiting_que) > 0 and waiting_que[0][1][0] == main_time):
            # waiting_que
            _, [t, d] = heapq.heappop(waiting_que)
            heapq.heappush(main_que, (t + d, [t, d]))
            while len(waiting_que) > 0 and waiting_que[0][1][0] == t:
                _, [t, d] = heapq.heappop(waiting_que)
                heapq.heappush(main_que, (t + d, [t, d]))

            # main_que がない場合、使用
            main_time = t

        # main_que
        while len(main_que) > 0 and main_que[0][1][0] + main_que[0][1][1] < main_time:
            _, [d, t] = heapq.heappop(main_que)

        if len(main_que) > 0:
            _, [d, t] = heapq.heappop(main_que)
            main_time += 1
            ans += 1

    print(ans)

if __name__ == '__main__':
    main()
