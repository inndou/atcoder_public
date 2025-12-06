import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    socks = [2] * n
    for i in range(m):
        a = a_s[i] - 1
        socks[a] -= 1

    if len(a_s) % 2 == 0:
        que = []
        for i in range(n):
            for j in range(socks[i]):
                heapq.heappush(que, i)

        ans = 0
        while len(que) > 0:
            value_a = heapq.heappop(que)
            value_b = heapq.heappop(que)
            ans += abs(value_a - value_b)
    else:
        middle = len(a_s) // 2
        a_middle = a_s[middle]

        # 前半
        que = []
        for i in range(a_middle - 1):
            # print(i)
            for j in range(socks[i]):
                heapq.heappush(que, i)

        ans = 0
        while len(que) > 0:
            value_a = heapq.heappop(que)
            value_b = heapq.heappop(que)
            ans += abs(value_a - value_b)

        # 後半
        que = []
        for i in range(a_middle, n):
            # print(i)
            for j in range(socks[i]):
                heapq.heappush(que, i)

        while len(que) > 0:
            value_a = heapq.heappop(que)
            value_b = heapq.heappop(que)
            ans += abs(value_a - value_b)

    print(ans)


if __name__ == '__main__':
    main()

















