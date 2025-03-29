import time
from datetime import datetime

def display_time():
        while True:
                    current_time = datetime.now()
        # 現在の分が5の倍数の時のみ表示
        if current_time.minute % 5 == 0:
                        print(f"{current_time.strftime('%H:%M')}")
        # 1分待機
        time.sleep(60)

if __name__ == "__main__":
    print("5分おきに時刻を表示します。Ctrl+Cで終了できます。")
    display_time()
