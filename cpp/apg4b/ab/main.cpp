#include <bits/stdc++.h>
using namespace std;

// 以下に、24時間表記の時計構造体 Clock を定義する

struct Clock
{
	int hour;
	int minute;
	int second;

	void set(int h, int m, int s) {
		hour = h;
		minute = m;
		second = s;
	}

	string to_str() {
		// "HH:MM:SS"
		// HH、MM、SSはそれぞれ時間、分、秒を2桁で表した文字列

		return "te";
	}


	void shift(int diff_second) {
		// diff_second 秒だけメンバ変数が表す時刻を変更する(ただし、日付やうるう秒は考えない)
		// diff_second の値が負の場合、時刻を戻す
		// diff_second の値が正の場合、時刻を進める
		// diff_second の値は -86400 ~ 86400 の範囲を取とりうる
	}
};



// -------------------
// ここから先は変更しない
// -------------------

int main() {
	// 入力を受け取る
	int hour, minute, second;
	cin >> hour >> minute >> second;
	int diff_second;
	cin >> diff_second;

	// Clock構造体のオブジェクトを宣言
	Clock clock;

	// set関数を呼び出して時刻を設定する
	clock.set(hour, minute, second);

	// 時刻を出力
	cout << clock.to_str() << endl;

	// 時計を進める(戻す)
	clock.shift(diff_second);

	// 変更後の時刻を出力
	cout << clock.to_str() << endl;
}
