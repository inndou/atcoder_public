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

    que: list[tuple[int, int]] = []
    for i in range(n):
        l, r = map(int, input().split())
        heapq.heappush(que, (r, l))

    left = 0
    ans = 0
    while len(que) > 0:
        while len(que) > 0 and que[0][1] < left:
            heapq.heappop(que)

        if len(que) > 0:
            l, r = heapq.heappop(que)
            left = l
            ans += 1

    print(ans)


if __name__ == '__main__':
    main()
