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
        dist_forwards = [0] * ((m + 1) // 2)
        for i in range(0, m - 1, 2):
            dist_forwards[(i + 2) // 2] += dist_forwards[i // 2] + abs(a_s[i] - a_s[i + 1])
        dist_backwards = [0] * ((m + 1) // 2)
        for i in range(m - 1, 1, -2):
            dist_backwards[(i - 2) // 2] += dist_backwards[i // 2] + abs(a_s[i] - a_s[i - 1])

        # print(dist_forwards)
        # print(dist_backwards)
        ans = sys.maxsize
        for i in range(0, m // 2 + 1):
            ans = min(ans, dist_forwards[i] + dist_backwards[i])
        if ans == sys.maxsize:
            ans = 0

    print(ans)


if __name__ == '__main__':
    main()

















