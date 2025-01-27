import heapq

q = int(input())

max_queue = []
min_queue = []
heapq.heapify(max_queue)
heapq.heapify(min_queue)
dists = {}

for i in range(q):
    queries = input().split()

    if(queries[0] == "1"):
        x = int(queries[1])
        heapq.heappush(max_queue, (-x, x))
        heapq.heappush(min_queue, (x, x))
        dists[x] = dists[x] if x in dists else 0
        dists[x] += 1
    elif(queries[0] == "2"):
        x = int(queries[1])
        c = int(queries[2])
        if x in dists:
            dists[x] -= min(c, dists[x])
    else:
        while True:
            priority, max_value = max_queue[0]
            if dists[max_value] == 0:
                heapq.heappop(max_queue)
            else:
                break

        while True:
            priority, min_value = min_queue[0]
            if dists[min_value] == 0:
                heapq.heappop(min_queue)
            else:
                break

        print(max_value - min_value)
