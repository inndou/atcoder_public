#include <bits/stdc++.h>
using namespace std;
using ll = long long;

int main(){
    ios::sync_with_stdio(false);
    cin.tie(nullptr);

    int n, l;
    cin >> n >> l;
    vector<int> ts(n);
    for (int i = 0; i < n; i++){
        cin >> ts[i];
    }

    // tの累積和
    vector<ll> t_cums(n + 1, 0);
    for (int i = 1; i <= n; i++){
        t_cums[i] = t_cums[i - 1] + ts[i - 1];
    }

    // ランダムに割り当てられる上限
    int base = 500000 / 100 / 2; // 2500
    vector<int> deploy_limits, deploy_limit_rests;
    for (int i = 0; i < n; i++){
        int t = ts[i];
        int deploy_limit = t / base;
        int deploy_limit_rest = t - deploy_limit * base;
        deploy_limits.push_back(deploy_limit);
        deploy_limit_rests.push_back(deploy_limit_rest);
    }
    int sum_deploy_limits = 0;
    for (int d : deploy_limits) sum_deploy_limits += d;
    int pair_rest = 200 - sum_deploy_limits;

    vector<int> idx(n);
    iota(idx.begin(), idx.end(), 0);
    sort(idx.begin(), idx.end(), [&](int i, int j){
        return deploy_limit_rests[i] > deploy_limit_rests[j];
    });
    for (int i : idx){
        if(pair_rest <= 0) break;
        deploy_limits[i]++;
        pair_rest--;
    }

    // ランダムに割り当てる
    vector<int> deploys;
    for (int i = 0; i < n; i++){
        for (int j = 0; j < deploy_limits[i]; j++){
            deploys.push_back(i);
        }
    }
    random_device rd;
    mt19937 rng(rd());
    shuffle(deploys.begin(), deploys.end(), rng);

    // 初期設定
    auto initializeAB = [&deploys]() -> int {
        int val = deploys.back();
        deploys.pop_back();
        return val;
    };
    vector<pair<int, int>> ab_pairs;
    for (int i = 0; i < n; i++){
        int a = initializeAB();
        int b = initializeAB();
        ab_pairs.push_back({a, b});
    }

    auto calculateScore = [&]() -> ll {
        ll score_sum = 0;
        unordered_map<int, int> pos_counts;
        int pos = 0;
        for (int i = 0; i < l; i++){
            int pos_pre = pos;
            int pos_count_pre = (pos_counts.count(pos_pre) ? pos_counts[pos_pre] : 0);
            if(pos_count_pre % 2 == 1)
                pos = ab_pairs[pos].first;
            else
                pos = ab_pairs[pos].second;
            pos_counts[pos_pre]++;
        }
        for (auto &p : pos_counts){
            int pos_idx = p.first;
            int count = p.second;
            ll score = 1000000LL - std::abs(count - ts[pos_idx]);
            score_sum += score;
        }
        return score_sum;
    };

    auto tryChange = [&](vector<pair<int, int>> cur) -> vector<pair<int, int>> {
        int rand_start = uniform_int_distribution<int>(0, 100)(rng);
        int rand_stop = uniform_int_distribution<int>(0, 100)(rng);
        if(rand_start > rand_stop) swap(rand_start, rand_stop);
        int sz = cur.size();
        int prefix_end = min(rand_start, sz);
        vector<pair<int, int>> prefix(cur.begin(), cur.begin() + prefix_end);
        int middle_len = 0;
        if(rand_start < sz)
            middle_len = min(rand_stop - rand_start, sz - rand_start);
        vector<pair<int, int>> middle(cur.begin() + min(rand_start, sz), cur.begin() + min(rand_start + middle_len, sz));
        vector<pair<int, int>> suffix;
        if(rand_start + middle_len < sz)
            suffix = vector<pair<int, int>>(cur.begin() + rand_start + middle_len, cur.end());
        reverse(middle.begin(), middle.end());
        vector<pair<int, int>> ret;
        ret.insert(ret.end(), prefix.begin(), prefix.end());
        ret.insert(ret.end(), middle.begin(), middle.end());
        ret.insert(ret.end(), suffix.begin(), suffix.end());
        return ret;
    };

    int try_max = 230; // 240 x 210 o
    ll score_max = calculateScore();
    for (int i = 0; i < try_max; i++){
        vector<pair<int, int>> tmp = ab_pairs;
        ab_pairs = tryChange(ab_pairs);
        ll score = calculateScore();
        double temperature = 1000.0 * (1.0 - double(i) / try_max);
        if(score > score_max){
            score_max = score;
        } else {
            double probability = exp((score - score_max) / temperature);
            double rand_val = uniform_real_distribution<double>(0.0, 1.0)(rng);
            if(probability > rand_val)
                score_max = score;
            else
                ab_pairs = tmp;
        }
    }
    ll score = calculateScore();

    // 出力
    for (auto &p : ab_pairs){
        cout << p.first << " " << p.second << "\n";
    }
    return 0;
}

