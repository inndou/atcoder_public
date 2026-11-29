import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    n_max = 10 ** 18 + 1

    ok = 0
    ng = n_max + 1
    while ng - ok > 1:
        mid = (ng + ok) // 2
        if(mid ** 3 <= n):
            ok = mid
        else:
            ng = mid

    i_max = ok
    for i in range(i_max + 1)[::-1]:
        num = str(i ** 3)
        j_max = len(num)
        is_match = True
        for j in range(j_max):
            if j > (j_max // 2) + 1:
                break

            if num[j] != num[j_max -j - 1]:
                is_match = False
                break

        if is_match:
            print(num)
            break

if __name__ == '__main__':
    main()
