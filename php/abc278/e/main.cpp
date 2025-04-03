#include <bits/stdc++.h>
using namespace std;


int main(){
    int H, W, n, h, w;
    cin >> H >> W >> n >> h >> w;

    vector<vector<int>> as(H, vector<int>(W));
    for(int i = 0; i < H; i++){
        for(int j = 0; j < W; j++){
            cin >> as[i][j];
        }
    }
    vector<vector<unordered_map<int,int>>> cums(H+1, vector<unordered_map<int,int>>(W+1));
    for(int i = 1; i <= H; i++){
        for(int j = 1; j <= W; j++){
            cums[i][j] = cums[i][j-1];
            cums[i][j][ as[i-1][j-1] ]++;
        }
    }
    for(int j = 1; j <= W; j++){
        for(int i = 1; i <= H; i++){
            for(const auto &kv : cums[i-1][j]) {
                cums[i][j][ kv.first ] += kv.second;
            }
        }
    }

    auto subtractMap = [](unordered_map<int,int> &base, const unordered_map<int,int> &delta){
        for(const auto &kv : delta){
            base[kv.first] -= kv.second;
        }
    };

    auto addMap = [](unordered_map<int,int> &base, const unordered_map<int,int> &delta){
        for(const auto &kv : delta){
            base[kv.first] += kv.second;
        }
    };

    for(int i = 0; i <= H - h; i++){
        for(int j = 0; j <= W - w; j++){
            auto maxis = cums[H][W];

            auto left_ups    = cums[i]  [j];
            auto left_down   = cums[i+h][j];
            auto right_up    = cums[i]  [j+w];
            auto right_downs = cums[i+h][j+w];

            subtractMap(right_downs, left_down);
            subtractMap(right_downs, right_up);
            addMap(right_downs, left_ups);
            subtractMap(maxis, right_downs);

            int ans = 0;
            for(const auto &kv : maxis){
                if(kv.second != 0){
                    ans++;
                }
            }

            cout << ans;
            if(j != W - w){
                cout << ' ';
            }
        }
        cout << '\n';
    }
    return 0;
}
