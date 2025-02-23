#include <iostream>
#include <vector>
#include <algorithm>
#include <bitset>
#include <limits>


int main() {
  // int n;
  // std::cin >> n;
  int h, w, k;
  std::cin >> h >> w >> k;
  std::vector<std::vector<char>> maps(h, std::vector<char>(w));
  for(int i = 0; i < h; i++) {
    for(int j = 0; j < w; j++) {
        std::cin >> maps[i][j];
     }
  }

  int h_bit = 1 << h;
  int ans_max = std::numeric_limits<int>::min();
  for(int i = 0; i < h_bit; i++) {
    std::bitset<10> bits(i);
    if (bits.count() > k)
    {
      continue;
    }
    std::vector<int> non_painted_w(w, 0);
    int ans = 0;
    int painted_h = 0;
    for(int j = 0; j < h; j++) {
      if((i & (1 << j)) == 0) { // 当てはまらない
        for(int l = 0; l < w; l++) {
          if(maps[j][l] == '.') { // 塗っていない
            non_painted_w[l] += 1;
          } else
          {
            ans++;
          }
        }
      } else {
        painted_h += 1;
      }
    }

    sort(non_painted_w.begin(), non_painted_w.end());
    std::reverse(non_painted_w.begin(), non_painted_w.end());
    // 追加で塗る
    for(int l = 0; l < k - painted_h ; l++) {
      ans += non_painted_w[l];
    }
    ans += painted_h * w;
    ans_max = std::max(ans_max, ans);
  }
  std::cout << ans_max << std::endl;
}

