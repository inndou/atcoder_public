import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    h, w, n = map(int, input().split())
    t = input()
    grids = []
    for _ in range(h):
        s = input()
        grids.append(s)

    y_s = [1, 0, -1, 0]
    x_s = [0, 1, 0, -1]
    k_dirs = {
        'D': 0,
        'R': 1,
        'U': 2,
        'L': 3,
    }


    ans = 0
    for i in range(h):
        for j in range(w):
            y = i
            x = j

            if grids[y][x] == '#':
                continue

            is_stopped = False
            for k in range(n):
                dir = k_dirs[t[k]]

                neighbor_y = y + y_s[dir]
                neighbor_x = x + x_s[dir]

                if neighbor_y < 0 or h <= neighbor_y or neighbor_x < 0 or w <= neighbor_x:
                    is_stopped = True
                    break

                if grids[neighbor_y][neighbor_x] == '#':
                    is_stopped = True
                    break

                y = neighbor_y
                x = neighbor_x

            if not is_stopped:
                ans += 1
    print(ans)



if __name__ == '__main__':
    main()
