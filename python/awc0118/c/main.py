import heapq
import os
import sys
from collections import deque

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    # a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    s = input()

    at_len = len('atcoder')
    que:list[tuple[int, int]] = []
    cnt = 0
    i = 0
    while i < n - at_len + 1:
        if s[i:i + at_len] == 'ATCODER':
            if i == 0 or i == n - at_len:
                pass
            else:
                pass
            cnt += 1
            i += at_len - 1
        else:
            if cnt != 0:
                heapq.heappush(que, (-cnt, cnt))
                cnt = 0

        i += 1



    if cnt != 0:
        heapq.heappush(que, (-cnt, cnt))

    # TODO 端のあつかい 端は + 1 -1の個所の省略
    ans = 0
    while len(que) > 0:
        priority, value = heapq.heappop(que)
        if m >= value + 1:
            ans += value
            m -= value + 1
        else:
            if m > 0:
                ans += m - 1
            break

    print(ans)

if __name__ == '__main__':
    main()
