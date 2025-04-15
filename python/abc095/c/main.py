import sys


def main() -> None:
    # n = int(input())
    a, b, c, x, y = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    ans = sys.maxsize
    for c_count in range(0, 10000000 + 1):
        # x
        a_count = max(x - (c_count // 2), 0)
        # y
        b_count = max(y - (c_count // 2), 0)
        ans = min(ans, a_count * a + b_count * b + c_count * c)
        # print(ans)

    print(ans)

if __name__ == '__main__':
    main()
