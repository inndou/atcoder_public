import sys


def main() -> None:
    s = input()
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    ans = -sys.maxsize
    for i in range(len(s)): # start
        for j in range(1, len(s) - i + 1): # length
            is_match = True
            for k in range(j): # char
                if s[i + k] != 'A' and s[i + k] != 'C' and s[i + k] != 'G' and s[i + k] != 'T':
                    is_match = False
                    break

            if is_match:
                ans = max(ans, j)

    if ans == -sys.maxsize:
        print(0)
    else:
        print(ans)



if __name__ == '__main__':
    main()
