// #include <iostream>
#include <bits/stdc++.h>
// #include <atcoder/all>
using namespace std;
// using namespace atcoder;

using ll   = long long;
using vi   = vector<int>;
using vll  = vector<ll>;
using pii  = pair<int,int>;
using pll  = pair<ll,ll>;

#define rep(i,n)       for(int i = 0; i < (int)(n); ++i)

int main() {
	int n;
	std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	int as[n];
	for(int i = 0; i < n; i++) {
		std::cin >> as[i];
	}

    map<int, int> b1;
    for(int i = 0; i < n; i++) {
        for(int j = i + 1; j < n; j++) {
            int key = as[i] + as[j];
            if (b1.count(key) == 0) {
                b1[key] = 1;
            } else {
                b1[key]++;
            }
        }
    }

    map<int, int> b2;
    for(int i = 0; i < n; i++) {
        for(int j = i + 1; j < n; j++) {
            for(int k = j + 1; k < n; k++) {
                int key = as[i] + as[j] + as[k];
                if (b2.count(key) == 0) {
                    b2[key] = 1;
                } else {
                    b2[key]++;
                }
            }
        }
    }

    int ans = 0;
    for (auto it: b1) {
        if (b2.count(1000 - it.first) != 0) {
            ans += it.second * b2[1000 - it.first];
        }
    }

    cout << ans << endl;
}

