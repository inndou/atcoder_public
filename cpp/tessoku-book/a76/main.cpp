#include <iostream>
#include <set>
#include <vector>


int bisecleft(const int* xs, int l, int n) {
  int ok = -1;
  int ng = n;
  while(ng - ok > 1) {
    int mid = (ok + ng) / 2;
    if(xs[mid] < l) {
      ok = mid;
    } else {
      ng = mid;
    }
  }
  return ok;
}

int bisecright(const int* xs, int r, int n) {
  int ok = n;
  int ng = -1;
  while(ok - ng > 1) {
    int mid = (ok + ng) / 2;
    if(xs[mid] > r) {
      ok = mid;
    } else {
      ng = mid;
    }
  }
  return ok;
}


int main() {
  // int n;
  // std::cin >> n;
  int n, w, l, r;
  std::cin >> n >> w >> l >> r;
  int xs[n];
  for(int i = 0; i < n; i++) {
  	std::cin >> xs[i];
  }

  std::pmr::vector<std::set<int>> graphs(n, std::set<int>());

  for(int i = 0; i < n; i++)
  {
    int left = bisecleft(xs, l + xs[i], n) + 1;
    int right = bisecright(xs, r + xs[i], n) - 1;
    for (int j = left; j <= right; j++)
    {
      graphs[i].insert(j);
    }
  }

  std::vector<int> dp(n, 0);
  dp[0] = 1;
  for (int i = 0; i < n; i++)
  {
    for (int j : graphs[i])
    {
      dp[j] += dp[i];
    }
  }

  int hoge = 0;
}






