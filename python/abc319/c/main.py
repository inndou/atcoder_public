import os
import sys
import itertools

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

happy_cnt = 0


def main() -> None:
    grids = []
    for i in range(3):
        c_s = list(map(int, input().split()))
        grids.append(c_s)

    permutations = itertools.permutations(range(9))
    for permutation_values in permutations:
        visited = [[False] * 3 for i in range(3)]
        dfs(permutation_values, grids, visited, 0)

    print(happy_cnt / 362880)


def umpackNode(n: int) -> tuple:
    y = n // 3
    x = n % 3
    return y, x

def judgeHorizontal(grids: list[list], visited: list[list], line: int):
    if visited[line][0] == True and visited[line][1] == True and grids[line][0] == grids[line][1] and visited[line][2] == False: return False
    if visited[line][0] == True and visited[line][2] == True and grids[line][0] == grids[line][2] and visited[line][1] == False: return False
    if visited[line][1] == True and visited[line][2] == True and grids[line][1] == grids[line][2] and visited[line][0] == False: return False
    return True

def judgeVertical(grids: list[list], visited: list[list], line: int):
    if visited[0][line] == True and visited[1][line] == True and grids[0][line] == grids[1][line] and visited[2][line] == False: return False
    if visited[0][line] == True and visited[2][line] == True and grids[0][line] == grids[2][line] and visited[1][line] == False: return False
    if visited[1][line] == True and visited[2][line] == True and grids[1][line] == grids[2][line] and visited[0][line] == False: return False
    return True

def judgeDiagonal(grids: list[list], visited: list[list]):
    if visited[0][0] == True and visited[1][1] == True and grids[0][0] == grids[1][1] and visited[2][2] == False: return False
    if visited[0][0] == True and visited[2][2] == True and grids[0][0] == grids[2][2] and visited[1][1] == False: return False
    if visited[1][1] == True and visited[2][2] == True and grids[1][1] == grids[2][2] and visited[0][0] == False: return False

    if visited[0][2] == True and visited[1][1] == True and grids[0][2] == grids[1][1] and visited[2][0] == False: return False
    if visited[0][2] == True and visited[2][0] == True and grids[0][2] == grids[2][0] and visited[1][1] == False: return False
    if visited[1][1] == True and visited[2][0] == True and grids[1][1] == grids[2][0] and visited[0][2] == False: return False
    return True

def dfs(permutation_values, grids: list[list], visited: list[list], depth) -> bool:
    global happy_cnt
    """
    :param permutation_values:
    :param grids:
    :param visited:
    :return:
    """

    # 再帰完了条件
    if depth == 9: # 末尾の場合、省略ok
        happy_cnt += 1
        return True

    permutation = permutation_values[depth]
    y, x = umpackNode(permutation)
    visited[y][x] = True

    # 9マス
    if not judgeHorizontal(grids, visited, 0): return False
    if not judgeHorizontal(grids, visited, 1): return False
    if not judgeHorizontal(grids, visited, 2): return False
    if not judgeVertical(grids, visited, 0): return False
    if not judgeVertical(grids, visited, 1): return False
    if not judgeVertical(grids, visited, 2): return False
    if not judgeDiagonal(grids, visited): return False

    if not dfs(permutation_values, grids, visited, depth + 1): return False

    visited[y][x] = False

    return True

if __name__ == '__main__':
    main()

























