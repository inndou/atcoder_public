import sys


def triangle(x1, y1, x2, y2, x3, y3, xy_dict):
    dist1 = (x1 - x2) ** 2 + (y1 - y2) ** 2
    dist2 = (x2 - x3) ** 2 + (y2 - y3) ** 2
    dist3 = (x3 - x1) ** 2 + (y3 - y1) ** 2


    if dist1 + dist2 == dist3: # 2
        x4 = x1 - x2 + x3
        y4 = y1 - y2 + y3
        if xy_dict[x4][y4]:
            # return dist1 ** (1/2) * dist2 ** (1/2)
            return dist1
    elif dist2 + dist3 == dist1: # 1
        x4 = x2 - x3 + x1
        y4 = y2 - y3 + y1
        if xy_dict[x4][y4]:
            # return dist2 ** (1/2) * dist3 ** (1/2)
            return dist2
    elif dist3 + dist1 == dist2: # 3
        x4 = x3 - x1 + x2
        y4 = y3 - y1 + y2
        if xy_dict[x4][y4]:
            # return dist3 ** (1/2) * dist1 ** (1/2)
            return dist3

    return -sys.maxsize

def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    xy_s = [list(map(int, input().split())) for _ in range(n)]
    xy_dict = [[False] * (n + 1) for _ in range(n + 1)]
    for i in range(n):
        x, y = xy_s[i]
        xy_dict[x][y] = True

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    ans_max = -sys.maxsize
    for i in range(n):
        for j in range(n):
            for k in range(n):
                if i == j or j == k or k == i:
                    continue

                x1, y1 = xy_s[i]
                x2, y2 = xy_s[j]
                x3, y3 = xy_s[k]

                ans = triangle(x1, y1, x2, y2, x3, y3, xy_dict)
                ans_max = max(ans, ans_max)

    print(ans_max)



if __name__ == '__main__':
    main()
