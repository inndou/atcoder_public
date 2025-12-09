#include <bits/stdc++.h>
using namespace std;

static const int N=30, M=10, K=10;
static const array<char,5> CHOICES = {'U','D','L','R','S'};

vector<vector<int>> V; // vertical_walls [N][N-1]
vector<vector<int>> H; // horizontal_walls [N-1][N]
vector<pair<int,int>> R0; // initial robot pos

// ---------- 操作列（presses）候補 ----------
vector<int> snakeH(int n){ // 水平スネーク（上→下）
    vector<int> p;
    for(int r=0;r<n;r++){
        if(r%2==0) for(int c=0;c<n-1;c++) p.push_back(1); // R
        else       for(int c=0;c<n-1;c++) p.push_back(3); // L
        if(r!=n-1) p.push_back(0); // D
    }
    int lim=2*n*n; if((int)p.size()>lim) p.resize(lim);
    return p;
}
vector<int> snakeV(int n){ // 垂直スネーク（左→右）
    vector<int> p;
    for(int c=0;c<n;c++){
        if(c%2==0) for(int r=0;r<n-1;r++) p.push_back(0); // D
        else       for(int r=0;r<n-1;r++) p.push_back(2); // U
        if(c!=n-1) p.push_back(1); // R
    }
    int lim=2*n*n; if((int)p.size()>lim) p.resize(lim);
    return p;
}
vector<int> snakeFromCorner(int n,int corner){ // 0:TL 1:TR 2:BR 3:BL
    auto p=snakeH(n);
    if(corner==0) return p;
    // 1: 右上スタート → 左右反転＋上下反転で整合を取る
    if(corner==1){ for(int &b:p){ if(b==1)b=3; else if(b==3)b=1; } }
    // 2: 右下
    if(corner==2){
        for(int &b:p){ if(b==0)b=2; else if(b==2)b=0; }
        reverse(p.begin(), p.end());
    }
    // 3: 左下
    if(corner==3){ for(int &b:p){ if(b==0)b=2; else if(b==2)b=0; } }
    return p;
}
vector<int> spiralCW(int n){ // 右回りスパイラル
    vector<int> p;
    int top=0,bot=n-1,left=0,right=n-1;
    while(top<=bot && left<=right){
        for(int c=left;c<right;c++) p.push_back(1); // →
        if(top==bot) break;
        for(int r=top;r<bot;r++) p.push_back(0);   // ↓
        if(left==right) break;
        for(int c=right;c>left;c--) p.push_back(3);// ←
        for(int r=bot;r>top+1;r--) p.push_back(2); // ↑ (top+1 まで)
        top++;bot--;left++;right--;
    }
    int lim=2*n*n; if((int)p.size()>lim) p.resize(lim);
    return p;
}

vector<vector<int>> buildPressCandidates(int n){
    vector<vector<int>> cand;
    cand.push_back(snakeH(n));
    cand.push_back(snakeV(n));
    for(int c=0;c<4;c++) cand.push_back(snakeFromCorner(n,c));
    cand.push_back(spiralCW(n));
    // 必要なら追加
    return cand;
}

// ---------- 割当の初期解 ----------
vector<vector<char>> baseAssign(){
    vector<vector<char>> A(K, vector<char>(M,'S'));
    // 0:D 1:R 2:U 3:L
    for(int j=0;j<M;j++){ A[0][j]='D'; A[1][j]='R'; A[2][j]='U'; A[3][j]='L'; }
    return A;
}
vector<vector<char>> randomAssign(mt19937 &rng){
    uniform_int_distribution<int> d(0,4);
    vector<vector<char>> A(K, vector<char>(M,'S'));
    for(int b=0;b<K;b++)for(int j=0;j<M;j++) A[b][j]=CHOICES[d(rng)];
    return A;
}

// ---------- シミュレーション（被覆セル数） ----------
int evalScore(const vector<vector<char>>& A, const vector<int>& presses){
    vector<vector<bool>> vis(N, vector<bool>(N,false));
    vector<pair<int,int>> pos=R0;
    for(auto [y,x]:pos) vis[y][x]=true;
    for(int btn:presses){
        for(int j=0;j<M;j++){
            char act=A[btn][j];
            auto [y,x]=pos[j];
            if(act=='D'){ if(y+1<N && H[y][x]==0) y++; }
            else if(act=='U'){ if(y-1>=0 && H[y-1][x]==0) y--; }
            else if(act=='R'){ if(x+1<N && V[y][x]==0) x++; }
            else if(act=='L'){ if(x-1>=0 && V[y][x-1]==0) x--; }
            pos[j]={y,x}; vis[y][x]=true;
        }
    }
    int tot=0;
    for(int y=0;y<N;y++) for(int x=0;x<N;x++) if(vis[y][x]) tot++;
    return tot;
}

// ---------- 近傍操作 ----------
struct Config{
    int ITER=1'000'000;          // 総試行回数（増やす）
    int RESTART_EVERY=80'000;    // 停滞で軽いリスタート
    int HARD_RESTARTS=3;         // マルチスタート回数
    double p_cell=0.60;          // 1セル変更
    double p_row=0.12;           // 1行まとめ変更（1ボタン×全ロボ）
    double p_col=0.12;           // 1列まとめ変更（1ロボ×全ボタン）
    double p_swapcol=0.10;       // 2ロボ列スワップ
    double p_shuffleDirs=0.06;   // 0..3ボタンの意味シャッフル
    double T0=5.0, T1=0.01;      // 温度
};

bool accept(int delta, double Temp, mt19937 &rng){
    if(delta>=0) return true;
    uniform_real_distribution<double> u(0.0,1.0);
    return u(rng) < exp(delta / max(1e-9,Temp));
}

vector<vector<char>> annealMix(const vector<vector<char>>& startA,
                               const vector<int>& presses,
                               const Config& cfg,
                               mt19937 &rng){
    auto best = startA;
    int bestScore = evalScore(best, presses);

    auto cur = best;
    int curScore = bestScore;

    uniform_int_distribution<int> dBtn(0,K-1), dRob(0,M-1), dChoice(0,4);
    uniform_real_distribution<double> ur(0.0,1.0);

    int since_improve=0;
    for(int it=0; it<cfg.ITER; ++it){
        // 温度
        double t=(double)it / max(1, cfg.ITER-1);
        double Temp = cfg.T0 * pow(cfg.T1/cfg.T0, t);

        // どの近傍？
        double r=ur(rng);
        int op=0;
        double acc=cfg.p_cell;
        if(r<acc) op=0;
        else if(r<(acc+=cfg.p_row)) op=1;
        else if(r<(acc+=cfg.p_col)) op=2;
        else if(r<(acc+=cfg.p_swapcol)) op=3;
        else op=4; // p_shuffleDirs

        // 変更バックアップ
        vector<pair<pair<int,int>, char>> changed;
        auto apply_cell=[&](){
            int b=dBtn(rng), j=dRob(rng);
            char old=cur[b][j];
            char cand=CHOICES[dChoice(rng)];
            if(cand==old) return false;
            changed.push_back({{b,j}, old});
            cur[b][j]=cand;
            return true;
        };
        auto apply_row=[&](){ // ボタン b の全ロボをランダム or 単一方向
            int b=dBtn(rng);
            char mode = CHOICES[dChoice(rng)];
            for(int j=0;j<M;j++){
                changed.push_back({{b,j}, cur[b][j]});
                // 50% は単一方向に統一、50% は各ロボ別ランダム
                if(((it+j)&1)==0) cur[b][j]=mode;
                else cur[b][j]=CHOICES[dChoice(rng)];
            }
            return true;
        };
        auto apply_col=[&](){ // ロボ j の全ボタンをランダム再割当
            int j=dRob(rng);
            for(int b=0;b<K;b++){
                changed.push_back({{b,j}, cur[b][j]});
                cur[b][j]=CHOICES[dChoice(rng)];
            }
            return true;
        };
        auto apply_swapcol=[&](){ // 2 ロボ列スワップ
            int a=dRob(rng), b=dRob(rng);
            if(a==b) return false;
            for(int btn=0; btn<K; ++btn){
                changed.push_back({{btn,a}, cur[btn][a]});
                changed.push_back({{btn,b}, cur[btn][b]});
                swap(cur[btn][a], cur[btn][b]);
            }
            return true;
        };
        auto apply_shuffleDirs=[&](){ // 0..3ボタン（D,R,U,L）の意味を入れ替え（S行はそのまま）
            array<int,4> perm = {0,1,2,3};
            shuffle(perm.begin(), perm.end(), rng);
            // perm[i] は旧 i の行が新 perm[i] 行へ移る、のではなく、
            // 「row i の内容を row perm[i] にコピーする」イメージ（破壊的）
            // 衝突を避けるため一時コピー使用
            auto snapshot = cur;
            for(int i=0;i<4;i++){
                for(int j=0;j<M;j++){
                    changed.push_back({{i,j}, cur[i][j]});
                    cur[i][j] = snapshot[perm[i]][j];
                }
            }
            return true;
        };

        bool ok=false;
        if(op==0) ok=apply_cell();
        else if(op==1) ok=apply_row();
        else if(op==2) ok=apply_col();
        else if(op==3) ok=apply_swapcol();
        else ok=apply_shuffleDirs();

        if(!ok){ it--; continue; }

        int newScore = evalScore(cur, presses);
        int delta = newScore - curScore;
        if(accept(delta, Temp, rng)){
            curScore=newScore;
            if(newScore>bestScore){ bestScore=newScore; best=cur; since_improve=0; }
            else since_improve++;
        }else{
            // 差し戻し
            for(auto &w:changed){ cur[w.first.first][w.first.second]=w.second; }
            since_improve++;
        }

        // 軽いリスタート（停滞）
        if(since_improve>=cfg.RESTART_EVERY){
            // best をベースに強めの撹拌
            cur=best; curScore=bestScore;
            // 30 回ほど col/row をランダム適用
            for(int k=0;k<30;k++){
                if(ur(rng)<0.5) apply_col(); else apply_row();
            }
            curScore=evalScore(cur, presses);
            since_improve=0;
        }
    }
    return best;
}

int main(){
    ios::sync_with_stdio(false);
    cin.tie(nullptr);

    int n,m,k; if(!(cin>>n>>m>>k)) return 0;
    R0.resize(m);
    for(int i=0;i<m;i++){ int y,x;cin>>y>>x; R0[i]={y,x}; }
    V.assign(n, vector<int>(n-1));
    for(int i=0;i<n;i++){ string s;cin>>s; for(int j=0;j<n-1;j++) V[i][j]=s[j]-'0'; }
    H.assign(n-1, vector<int>(n));
    for(int i=0;i<n-1;i++){ string s;cin>>s; for(int j=0;j<n;j++) H[i][j]=s[j]-'0'; }

    // 乱数
    mt19937 rng((uint64_t)chrono::high_resolution_clock::now().time_since_epoch().count());

    // 操作列候補を作る
    auto pressCandidates = buildPressCandidates(n);

    // 探索設定（ここを増やすと“回数を増やす”）
    Config cfg;
    // cfg.ITER = 3'000'000;      // ←大きくする
    cfg.ITER = 300;      // ←大きくする
    // cfg.RESTART_EVERY = 120'000;
    cfg.RESTART_EVERY = 12;
    cfg.HARD_RESTARTS = 4;     // マルチスタート回数

    // ベストを探す
    int globalBest = -1;
    vector<vector<char>> bestAssign;
    vector<int> bestPress;

    for(const auto& presses : pressCandidates){
        // マルチスタート：base / random など
        for(int hs=0; hs<cfg.HARD_RESTARTS; ++hs){
            auto init = (hs%2==0) ? baseAssign() : randomAssign(rng);
            auto A = annealMix(init, presses, cfg, rng);
            int sc = evalScore(A, presses);
            if(sc>globalBest){
                globalBest=sc; bestAssign=A; bestPress=presses;
            }
        }
    }

    // 出力：K 行（各行 M 文字：U/D/L/R/S）、つづけてボタンID列
    for(int b=0;b<k;b++){
        for(int j=0;j<m;j++){
            cout<<bestAssign[b][j]<<(j+1==m?'\n':' ');
        }
    }
    for(int btn:bestPress) cout<<btn<<"\n";
}

