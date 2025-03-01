#include <iostream>
#include <vector>

int main() {
  int n;
  std::cin >> n;
  // int n, m;
 // std::cin >> n >> m;
  std::vector<std::vector<int>> maps(n, std::vector<int>(n));
  std::vector<int> ys(n);
  std::vector<int> xs(n);
  for(int i = 0; i < n; i++) {
    for(int j = 0; j < n; j++) {
      std::cin >> maps[i][j];
      if(maps[i][j] != 0) {
        ys[i] = maps[i][j];
        xs[j] = maps[i][j];
      }
    }
  }

  int ans = 0;
  for (int i = 0; i < n; i++)
  {
    for (int j = i + 1; j < n; j++)
    {
      if (xs[i] > xs[j])
      {
        std::swap(xs[i], xs[j]);
        ans++;
      }
      if (ys[i] > ys[j])
      {
        std::swap(ys[i], ys[j]);
        ans++;
      }
    }
  }

  std::cout << ans << std::endl;
 }

