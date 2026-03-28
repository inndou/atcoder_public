import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    v_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    v_s.sort()

    que: list[tuple[float, int, int]] = []
    for i in range(m):
        d, t = map(int, input().split())
        heapq.heappush(que, (d / t, d, t))

    ans = 0
    for v in v_s:
        if len(que) > 0 and que[0][1] <= v * que[0][2]:
            heapq.heappop(que)
            ans += 1
    print(ans)


if __name__ == '__main__':
    main()
