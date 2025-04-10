import sys


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    a_s = [list(map(int, input().split())) for _ in range(n)]

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    ans = -sys.maxsize
    for c1 in range(m):
        for c2 in range(m):
            if c1 == c2:
                continue

            sum = 0
            for r in range(n):
                sum += max(a_s[r][c1], a_s[r][c2])

            ans = max(ans, sum)

    print(ans)

if __name__ == '__main__':
    main()
