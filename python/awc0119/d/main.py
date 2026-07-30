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

    que: list[tuple[int, tuple[int, int]]] = []
    for i in range(n):
        e, c = map(int, input().split())
        heapq.heappush(que, (e, (e, c)))

    d_s = list(map(int, input().split()))
    d_s.sort()

    c_sum = 0
    e_cur = -1 # TODO
    ans = 0
    for i in range(m):
        d = d_s[i]
        if c_sum == 0:
            if len(que) > 0:
                priority, (e_cur, c_cur) = heapq.heappop(que)
                c_sum = c_cur
                if e_cur >= d:
                    c_sum -= 1
                    ans += 1
                else:
                    break
            else:
                break
        else:
            if e_cur >= d:
                c_sum -= 1
                ans += 1
            else:
                if len(que) > 0:
                    priority, (e_cur, c_cur) = heapq.heappop(que)
                    c_sum = c_cur
                    if e_cur >= d:
                        c_sum -= 1
                        ans += 1
                    else:
                        break
                else:
                    break

    print(ans)

if __name__ == '__main__':
    main()
