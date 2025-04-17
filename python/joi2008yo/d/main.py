

def main() -> None:
    m = int(input())
    xy_s = [list(map(int, input().split())) for _ in range(m)]
    n = int(input())
    xy_pic_s = [list(map(int, input().split())) for _ in range(n)]
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]


    xy_pic_set = set()
    for x_pic, y_pic in xy_pic_s:
        xy_pic_set.add((x_pic, y_pic))

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    for x_pic, y_pic in xy_pic_s:
        x_init, y_init = xy_s[0]
        x_diff, y_diff = (x_init - x_pic, y_init - y_pic)

        is_ok = True
        for x, y in xy_s:
            x_cand = x - x_diff
            y_cand = y - y_diff
            if not (x_cand, y_cand) in xy_pic_set:
                is_ok = False
                break

        if is_ok:
            print(-x_diff, -y_diff)
            # print('ok')






if __name__ == '__main__':
    main()
