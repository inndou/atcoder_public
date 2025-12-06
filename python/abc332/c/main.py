import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    s = input()
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    food_cnt = 0
    logo_cnt = 0
    ans = -sys.maxsize
    for i in range(n):
        char = s[i]
        if char == '0':
            # 清算
            ans_tmp = max(0, food_cnt - m)
            ans_tmp += logo_cnt
            ans = max(ans, ans_tmp)

            food_cnt = 0
            logo_cnt = 0
        elif char == '1':
            food_cnt += 1
        else:
            logo_cnt += 1

    # 清算
    ans_tmp = max(0, food_cnt - m)
    ans_tmp += logo_cnt
    ans = max(ans, ans_tmp)

    print(ans)



if __name__ == '__main__':
    main()
