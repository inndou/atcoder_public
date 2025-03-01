#include <iostream>
#include <vector>
#include <tuple>
#include <algorithm>
#include <map>
#include <queue>

int main() {
  // int n;
  // std::cin >> n;
  int n, m;
  std::cin >> n >> m;
  std::vector<std::map<int, std::pair<int, int>>> maps(n, std::map<int, std::pair<int, int>>());
  for(int i = 0; i < m; i++) {
    int a, b, c, d;
    std::cin >> a;
    std::cin >> b;
    std::cin >> c;
    std::cin >> d;
    // maps[a - 1][b - 1].first = c;
    // maps[a - 1][b - 1].second = d;
    maps[a - 1][b - 1] = {c, d};
    maps[b - 1][a - 1] = {c, d};
  }

  std::vector<bool> visiteds(n, false);
  std::vector<int> dists(n, -1);
  dists[0] = 0;
  std::priority_queue<std::pair<int, int>> heap;


  // char hoge = 'a';
}

