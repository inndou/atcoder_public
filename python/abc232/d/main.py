import sys

#n = int(input())
h, w = map(int, input().split())
#a_s = input().split()
maps: list[list[str]] = []
for i in range(h):
   maps.append(list(input()))

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

ans: int  = - sys.maxsize
dp: list[list[int]] = [[- sys.maxsize] * w for _ in range(h)]
def dfs(h_count: int, w_count: int, depth: int) -> None:
    # 再帰完了条件
    # ノードベースの判定
    # 範囲外
    global ans
    if h_count < 0 or h <= h_count or w_count < 0 or w <= w_count:
        ans = max(ans, depth - 1)
        return

    # 探索済み
    if dp[h_count][w_count] >= depth:
        return

    # 壁
    if maps[h_count][w_count] == "#":
        ans = max(ans, depth - 1)
        return

    dp[h_count][w_count] = depth
    dfs(h_count + 1, w_count, depth + 1)
    dfs(h_count, w_count + 1, depth + 1)

dfs(0, 0, 1)
print(ans)
