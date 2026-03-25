
def t(p: float, x: float):
    return x + p / (2 ** (x / 1.5))


def bisec(p):
    ok = 0
    ng = 1000
    for i in range(100):
        mid1 = ok + (ng - ok) / 3
        mid2 = ng - (ng - ok) / 3
        if t(p, mid1) > t(p, mid2):
            ok = mid1
        else:
            ng = mid2

    return ok

def main() -> None:
    p = float(input())

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    ans = bisec(p)
    print(t(p, ans))
    # print(bisec(p))

if __name__ == '__main__':
    main()
