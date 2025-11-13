import os
from collections import deque
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]


    que = deque()
    que.append(['', 10])
    cnt = 0
    while len(que) > 0:
        num, min_digit = que.popleft()

        need_exit_loop = False
        for digit in range(min_digit):
            if num == '' and digit == 0: continue
            num_cur = num + str(digit)

            que.append([num_cur, digit])
            cnt += 1
            # print(num_cur)
            if cnt >= n:
                need_exit_loop = True
                print(num_cur)
                break

        if need_exit_loop:
            break


if __name__ == '__main__':
    main()
