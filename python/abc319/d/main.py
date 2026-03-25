import sys


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    l_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    # print(l_s)

    # print(calc(26, l_s))

    ok = -1
    ng = 10 ** 18 * 1
    while ng - ok > 1:
        mid = (ok + ng) // 2
        if calc(mid, l_s) > m:
            ok = mid
        else:
            ng = mid

    print(ok + 1)


def calc(width: int, l_s) -> int:
    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    is_used = False
    height = 0
    rest = width
    i = 0
    while i < len(l_s): # TODO pythonのループ
    # for i in range(len(l_s)):
        l = l_s[i]
        if is_used:
            if rest >= l + 1:
                rest -= l + 1
                i += 1
            else:
                rest = width
                is_used = False
        else:
            if rest >= l:
                rest -= l
                height += 1
                is_used = True
                i += 1
            else:
                return sys.maxsize

    return height



if __name__ == '__main__':
    main()
