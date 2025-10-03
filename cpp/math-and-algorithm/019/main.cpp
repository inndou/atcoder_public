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
	ll as[n];
    vector<ll> dists(3, 0);
	for(int i = 0; i < n; i++) {
		std::cin >> as[i];
	    dists[as[i] - 1]++;
	}

    ll ans = 0;
    for(int i = 0; i < 3; i++) {
        ans += dists[i] * (dists[i] - 1) / 2;
    }

    cout << ans << endl;
}

