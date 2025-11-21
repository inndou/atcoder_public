import os
import sys
from argparse import ArgumentError

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    polies = []
    for i in range(3):
        polies.append([[''] * 4 for i in range(4)])
    # print(polies)
    sharp_cnt = 0
    for i in range(3):
        for j in range(4):
            lines = list(input())
            polies[i][j] = lines
            for k in range(4):
                if lines[k] == '#':
                    sharp_cnt += 1

    # バリデーション
    if sharp_cnt != 16:
        print('No')
        return



    # for i in range(3):
    #     print(*polies[i], sep='\n')
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    # 回転(2) * 位置(3) * 枚数 * x(判定) * y(判定) * 3
    # 4 * 4 * 7 * 7 * 7 * 3 * 4 * 4 * 3
    for right_angle_0 in [0, 90, 180, 270]: # 回転
        for right_angle_1 in [0, 90, 180, 270]:
            # for right_angle_2 in [0, 90, 180, 270]: # 3つめは固定でok

            poly_0 = rotate_right(polies[0], right_angle_0)
            poly_1 = rotate_right(polies[1], right_angle_1)
            poly_2 = polies[2]  # 3つめは固定で

            for position_y_0 in range(-3, 7):  # 位置 TODO 切り詰められる
                for position_x_0 in range(-3, 7):
                    for position_y_1 in range(-3, 7):
                        for position_x_1 in range(-3, 7):
                            for position_y_2 in range(-3, 7):
                                for position_x_2 in range(-3, 7):

                                    # if right_angle_0 == 0 and right_angle_1 == 270:
                                    #     if position_y_0 == -1 and position_x_1 == -1 and position_y_1 == 1 and position_x_2 == 1:
                                            # TODO 正解のときの出力確認用
                                            # import pydevd_pycharm
                                            # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True,
                                            #                         stderrToServer=True)
                                            # print(*poly_0, sep='\n')
                                            # print("\n")
                                            # print(*poly_1, sep='\n')
                                            # print("\n")
                                            # print(*poly_2, sep='\n')

                                    if judge_all_tiles(
                                            poly_0,
                                            poly_1,
                                            poly_2,
                                            -position_y_0,
                                            -position_x_0,
                                            -position_y_1,
                                            -position_x_1,
                                            -position_y_2,
                                            -position_x_2,
                                    ):
                                        print('Yes')
                                        return

    print('No')



def judge_all_tiles(
        poly_0: list[list[str]],
        poly_1: list[list[str]],
        poly_2: list[list[str]],
        position_y_0: int,
        position_x_0: int,
        position_y_1: int,
        position_x_1: int,
        position_y_2: int,
        position_x_2: int,
)-> bool:
    for y in range(4):
        for x in range(4):
            if not is_tile_correct(
                    poly_0,
                    poly_1,
                    poly_2,
                    y + position_y_0,
                    y + position_y_1,
                    y + position_y_2,
                    x + position_x_0,
                    x + position_x_1,
                    x + position_x_2,
            ):
                return False

    return True


def is_tile_correct(
        list_0: list[list[str]],
        list_1: list[list[str]],
        list_2: list[list[str]],
        y_0: int,
        y_1: int,
        y_2: int,
        x_0: int,
        x_1: int,
        x_2: int
)-> bool:
    if 0 <= y_0 < 4 and 0 <= x_0 < 4:
        cell_0 = list_0[y_0][x_0]
    else:
        cell_0 = None
    if 0 <= y_1 < 4 and 0 <= x_1 < 4:
        cell_1 = list_1[y_1][x_1]
    else:
        cell_1 = None
    if 0 <= y_2 < 4 and 0 <= x_2 < 4:
        cell_2 = list_2[y_2][x_2]
    else:
        cell_2 = None

    # if cell_0 is None or cell_1 is None or cell_2 is None: # TODO 範囲外は抜け出さないで空白扱い
    #     return False

    fill_cnt = 0
    if cell_0 == '#':
        fill_cnt += 1
    if cell_1 == '#':
        fill_cnt += 1
    if cell_2 == '#':
        fill_cnt += 1

    return fill_cnt == 1

def rotate_right(grids: list[list[str]], rotate_type: int)->list[list[str]]:
    results = [[''] * 4 for i in range(4)]
    for y in range(4):
        for x in range(4):
            if rotate_type == 0:
                results[y][x] = grids[y][x]
            elif rotate_type == 90:
                results[y][x] = grids[4 - x - 1][y]
            elif rotate_type == 180:
                results[y][x] = grids[4 - y - 1][4 - x - 1]
            elif rotate_type == 270:
                results[y][x] = grids[x][4 - y - 1]
            else:
                raise ArgumentError('rotate_type')


    return results



if __name__ == '__main__':
    main()
