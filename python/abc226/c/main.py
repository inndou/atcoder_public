
import heapq
import sys

n = int(input())
#n, m = map(int, input().split())
#a_s = input().split()
graphs: list[{}] = [{} for _ in range(n)]
first_time: int = 0
for i in range(n):
   t, k, *a_s = map(int, input().split())
   if i == 0:
       first_time = t
   for a in a_s:
       graphs[i][a - 1]  =  t

# # ダイクストラ
# que = []
# heapq.heapify(que)
# heapq.heappush(que, (n - 1, graphs))
#
# dists: list[int] = [sys.maxsize] * n
# dists[n - 1] = 0
#
# # import pydevd_pycharm
# # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)
#
# while len(que) > 0:
#     node, _ = heapq.heappop(que)
#     dist: int = dists[node]
#
#     for neighbor_node, additional_dist in graphs[node].items():
#         # 探索済み + 距離
#         if dist + additional_dist > dists[neighbor_node]:
#             continue
#
#         dists[neighbor_node] = dist + additional_dist
#         # TODO どう？
#         heapq.heappush(que, (neighbor_node, - (dist + additional_dist)))
#
# print(dists[0] + first_time)





