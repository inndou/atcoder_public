import heapq

q = int(input())

que = []
heapq.heapify(que)
mod: int = 0

for i in range(q):
   queries = input().split(' ')

   if queries[0] == '1':
       x: int = int(queries[1])
       heapq.heappush(que, (x - mod, x)) # 小さいもの
   elif queries[0] == '2':
       x: int = int(queries[1])
       mod += x
   else:
       priority, ans = heapq.heappop(que)
       print(priority + mod)


