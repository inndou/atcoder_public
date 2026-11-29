import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())

    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]


    while n % 2 == 0:
        n //= 2

    while n % 3 == 0:
        n //= 3

    if n == 1:
        print("Yes")
    else:
        print("No")




    # while n % 2 == 0:
    #     n //= 2
    #
    # while n % 3 == 0:
    #     n //= 3
    #
    # print('Yes' if n == 1 else 'No')

if __name__ == '__main__':
    main()
