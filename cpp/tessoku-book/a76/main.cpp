#include <iostream>
#include <set>
#include <vector>
#include <memory_resource>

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
  int xs[n + 1];
  for(int i = 0; i < n; i++) {
  	std::cin >> xs[i];
  }
  xs[n] = w;

  std::vector<std::set<long>> graphs(n + 1, std::set<long>());
  long mod = 1000000007;

  for(int i = 0; i < n + 1; i++)
  {
    int left = bisecleft(xs, l + xs[i], n + 1) + 1;
    int right = bisecright(xs, r + xs[i], n + 1) - 1;
    for (int j = left; j <= right; j++)
    {
      graphs[i].insert(j);
    }
  }

  std::vector<int> dp(n + 1, 0);
  dp[0] = 1;
  for (int i = 0; i < n + 1; i++)
  {
    for (int j : graphs[i])
    {
      dp[j] += dp[i] % mod;
    }
  }

  std::cout << dp[n] << std::endl;
}






