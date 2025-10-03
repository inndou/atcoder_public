import numpy as np

def battle(hero_num, satan_base_power, satan_attack_freq):
    hero_hps = np.full(hero_num, 100, dtype = np.int32)
    satan_hp = 1000000

    satan_action_count = 0
    turn_count = 0

    while True:
        hero_actions = np.zeros(hero_num, dtpye=np.int32) # normal
        hero_actions[hero_hps <= 0] = -1
        hero_actions[hero_hps >= 60] = 1 # heavy
        hero_actions[np.logical_and(hero_hps) > 0, hero_hps <= 20] = 2 # cure

        normal_attack_dmg = np.sum(hero_actions == 0) * 100
        heavy_attack_dmg = np.sum(hero_actions == 1) * 150
        hero_hps[hero_actions == 1] -= 20
        cure_volume = np.sum(hero_actions == 2)
        hero_hps[hero_hps > 0] += cure_volume
        hero_hps = np.clip(hero_hps, 0, 100)

        satan_hp -= normal_attack_dmg + heavy_attack_dmg
        if satan_hp <= 0:
            break

        for i in range(satan_attack_freq):
            alive_targets = np.where(hero_hps > 0)[0]

            if len(alive_targets) == 0:
                break

            if satan_action_count % 2 == 0:
                hero_hps[alive_targets[0]] -= satan_base_power
            else:
                hero_hps[alive_targets[:3]] -= satan_base_power // 2

            hero_hps = np.clip(hero_hps, 0, 100)
            satan_action_count += 1


        turn_count += 1

        if np.sum(hero_hps) == 0:
            break

    return np.sum(hero_hps > 0), turn_count








# def battle(hero_num, satan_base_power, satan_attack_freq):
#     # 勇者・魔王のHP
#     hero_hps = [100] * hero_num
#     satan_hp = 1000000
#     # import pydevd_pycharm
#     # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)
#     # 魔王の行動カウンター・ターン数のカウンター
#     satan_action_count = 0
#     turn_count = 0
#
#     while(True):
#         ## 勇者側行動
#         # 勇者の行動選択 -1: 死亡 0: 通常攻撃 1:捨て身攻撃 2: 回復
#         # ターン開始時の勇者のHPをもとに、勇者の行動を決めよう
#         hero_actions = [''] * hero_num
#         for index, hero_hp in enumerate(hero_hps):
#             if hero_hp >= 60:
#                 hero_actions[index] = 'sutemi'
#             elif hero_hp <= 20:
#                 hero_actions[index] = 'kaifuku'
#             else:
#                 hero_actions[index] = 'tuujou'
#
#         # 通常攻撃、捨て身攻撃のダメージの計算
#         # 捨て身攻撃をした勇者のHPを引く
#         # 通常攻撃、捨て身攻撃のダメージを魔王から引く
#         for index, hero_action in enumerate(hero_actions):
#             if hero_hps[index] <= 0:
#                 continue
#
#             if hero_action == 'sutemi':
#                 hero_hps[index] -= 20
#                 satan_hp -= 150
#             elif hero_action == 'tuujou':
#                 satan_hp -= 100
#
#
#         # 回復量を求めて(そのターンに生存している勇者の数)、生存者のHPの回復
#         # 回復によって100を超えた場合、100とする
#         for index, hero_action in enumerate(hero_actions):
#             if hero_hps[index] <= 0:
#                 continue
#
#             if hero_action == 'kaifuku':
#                 for index in range(len(hero_hps)):
#                     hero_hps[index] += 1
#                     if hero_hps[index] > 100:
#                         hero_hps[index] = 100
#
#
#         # 戦闘終了判定: 勝利した場合、ループを抜ける
#         if satan_hp <= 0:
#             break
#
#         # 魔王の行動(1ターンに複数回行動することがあるので、for文
#         for i in range(satan_attack_freq):
#             # 生存している勇者のインデックスを調べる
#             alive_hero_indexes = [i for i, hero_hp in enumerate(hero_hps) if hero_hp > 0]
#             # 生存者がいない場合、ループを抜ける
#             if len(alive_hero_indexes) == 0:
#                 break
#
#             # 魔王の行動カウンターが偶数の場合、通常攻撃
#             # そうでない場合、範囲攻撃
#             # 魔王の攻撃によって0を下回った場合、0とする
#             if satan_action_count % 2 == 0:
#                 attach_count = 0
#                 for index in alive_hero_indexes:
#                     if attach_count >= 3:
#                         break
#                     hero_hps[index] -= satan_base_power // 2
#                     if hero_hps[index] < 0:
#                         hero_hps[index] = 0
#                     attach_count += 1
#             else:
#                 hero_hps[0] -= satan_base_power
#
#             # 魔王の行動カウンターに1を足す
#             satan_action_count += 1
#
#         # 魔王の行動完了後、ターン経過
#         turn_count += 1
#
#         # 戦闘終了判定: 勇者が全滅した場合、ループを抜ける
#         alive_hero_num = len([True for _, hero_hp in enumerate(hero_hps) if hero_hp > 0])
#         if alive_hero_num == 0:
#             break
#
#     alive_hero_num = len([True for _, hero_hp in enumerate(hero_hps) if hero_hp > 0])
#
#     return alive_hero_num, turn_count
#
# print(battle(170, 80, 1))