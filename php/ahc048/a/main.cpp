#include <bits/stdc++.h>
using namespace std;

// ------------------------- UnionFind ----------------------------------
class UnionFind {
public:
    vector<int> parent, size;
    UnionFind(int n): parent(n, -1), size(n,1) {}
    int find(int x) {
        if (parent[x] < 0) return x;
        int p = x;
        while (parent[p] >= 0) p = parent[p];
        while (x != p) { int nxt = parent[x]; parent[x] = p; x = nxt; }
        return p;
    }
    bool unite(int a, int b) {
        int ra = find(a), rb = find(b);
        if (ra == rb) return false;
        if (ra < rb) swap(ra, rb);
        parent[rb] = ra;
        size[ra] += size[rb];
        return true;
    }
    bool connected(int a, int b) { return find(a) == find(b); }
    int rootSize(int x) { return size[find(x)]; }
};

// ------------------------- Cell & UnitedCell --------------------------
struct Cell { int i, j; };
struct UnitedCell {
    array<double,3> colors;
    vector<Cell> cells;
    double volume;
    int volume_max;
    int initial_tube;
    UnitedCell(): colors{0,0,0}, volume(0), volume_max(0), initial_tube(0) {}
};

// ------------------------- WallMaker ----------------------------------
class WallMaker {
    int n;
    vector<vector<int>> walls;
public:
    WallMaker(int n): n(n) {}
    vector<vector<int>> initialWall(int base) {
        walls.clear();
        for (int i = 0; i < n; i++) walls.emplace_back(n-1, base);
        for (int i = 0; i < n-1; i++) walls.emplace_back(n, base);
        return walls;
    }
    void outputAllWall(const vector<vector<int>>& w) {
        for (auto &row: w) {
            for (int j = 0; j < (int)row.size(); j++)
                cout << row[j] << (j+1<row.size()? ' ':'\n');
        }
    }
};

// ------------------------- RandomSelector ----------------------------
class RandomSelector {
public:
    vector<array<double,3>> baseColors;
    mt19937 mt;
    RandomSelector(const vector<array<double,3>>& colors)
        : baseColors(colors), mt(12345) {}
    array<int,3> selectTube(int n) {
        uniform_int_distribution<int> dType(0, baseColors.size()-1);
        uniform_int_distribution<int> dN(0, n-1);
        return {dN(mt), dN(mt), dType(mt)};
    }
    array<int,4> selectHorizontal(int n) {
        uniform_int_distribution<int> dI(0, n-2), dJ(0, n-1);
        int i = dI(mt), j = dJ(mt);
        return {i,j,i+1,j};
    }
    array<int,4> selectVertical(int n) {
        uniform_int_distribution<int> dI(0, n-1), dJ(0, n-2);
        int i = dI(mt), j = dJ(mt);
        return {i,j,i,j+1};
    }
};

// ------------------------- PaletteMaker ----------------------------------
class PaletteMaker {
public:
    int n;
    UnionFind uf;
    vector<array<double,3>> baseColors;
    vector<vector<UnitedCell>> roots;

    PaletteMaker(int _n, const vector<array<double,3>>& colors)
        : n(_n), uf(_n*_n), baseColors(colors) {}

    int toNode(int i, int j) const { return i*n + j; }
    pair<int,int> toIJ(int node) const { return { node/n, node%n }; }

    vector<vector<UnitedCell>> initialPalette(int maxInit=400) {
        roots.assign(n, vector<UnitedCell>(n));
        int cnt = 0;
        for (int i = 0; i < n; i++) for (int j = 0; j < n; j++) {
            if (cnt++ >= maxInit) return roots;
            int t = rand() % baseColors.size();
            auto &uc = roots[i][j];
            uc.initial_tube = t;
            uc.colors = baseColors[t];
            uc.cells.push_back({i,j});
            uc.volume = uc.volume_max = 1;
        }
        return roots;
    }

    pair<int,int> findNearest(const array<double,3>& target) {
        double best = DBL_MAX;
        pair<int,int> ret = {-1,-1};
        for (int i = 0; i < n; i++) for (int j = 0; j < n; j++) {
            auto &uc = roots[i][j];
            if (uc.volume < 1) continue;
            double d = 0;
            for (int k = 0; k < 3; k++) d += pow(uc.colors[k] - target[k], 2);
            d = sqrt(d);
            if (d < best) { best = d; ret = {i,j}; }
        }
        return ret;
    }
    void pickColor(int i, int j) { roots[i][j].volume -= 1; }
};

// ------------------------- Score Calculation --------------------------
double calcScore(double errScore, long long d, int addCount, int h) {
    return 1 + d * (addCount - h) + round(errScore * 1e4);
}

int main(){
    ios::sync_with_stdio(false);
    cin.tie(nullptr);

    int n, k, h;
    long long t, d;
    cin >> n >> k >> h >> t >> d;
    vector<array<double,3>> colors(k);
    for (int i = 0; i < k; i++)
        cin >> colors[i][0] >> colors[i][1] >> colors[i][2];
    vector<array<double,3>> targets(h);
    for (int i = 0; i < h; i++)
        cin >> targets[i][0] >> targets[i][1] >> targets[i][2];

    WallMaker wm(n);
    auto walls = wm.initialWall(1);
    PaletteMaker pm(n, colors);
    auto palettes = pm.initialPalette();

    wm.outputAllWall(walls);
    int outCnt = 0;
    for (int i = 0; i < n && outCnt < 400; i++)
        for (int j = 0; j < n && outCnt < 400; j++) {
            cout << "1 " << i << " " << j << " "
                 << palettes[i][j].initial_tube << '\n';
            outCnt++;
        }

    RandomSelector rs(colors);
    int addCount = 0;
    double errSum = 0;

    for (int idx = 0; idx < h; idx++) {
        if (idx >= 300 && idx % 100 == 0) {
            for (int q = 0; q < 100; q++) {
                auto a = rs.selectTube(n);
                cout << "1 " << a[0] << " " << a[1] << " " << a[2] << '\n';
                addCount++;
            }
        }
        auto [i, j] = pm.findNearest(targets[idx]);
        if (i >= 0) {
            cout << "2 " << i << " " << j << '\n';
            pm.pickColor(i, j);
        }
    }

    // Example score calc (if needed)
    double score = calcScore(errSum, d, addCount + 400, h);
    // cout << "# Score = " << score << '\n';

    return 0;
}
