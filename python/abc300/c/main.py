
#n = int(input())
h, w = map(int, input().split())
#a_s = input().split()
graphs: list[list[str]]  = []
for i in range(h):
   graphs.append(list(input()))

anss: list[int] = [0] * min(h, w)
for i in range(h):
   for j in range(w):
      if graphs[i][j] == "#":
         k: int = 1
         while True:
            if 0 <= i + k <= h - 1 and 0 <= j + k <= w - 1 and 0 <= i - k <= h - 1 and 0 <= j - k <= w - 1\
               and graphs[i + k][j + k] == "#" and graphs[i + k][j - k] == "#" and graphs[i - k][j + k] == "#" and graphs[i - k][j - k] == "#":
               k += 1
            else:
               break

         if k > 1:
            # import pydevd_pycharm
            # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

            anss[k - 2] += 1

print(*anss)
