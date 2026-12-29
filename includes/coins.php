<?php
declare(strict_types=1);

function today_str(): string
{
    return date('Y-m-d');
}

function coin_balance(?array $user): int
{
    return $user === null ? 0 : max(0, (int)($user['coins'] ?? 0));
}

function daily_tasks(): array
{
    return [
        'daily_login' => [
            'coins' => 10, 'auto' => false,
            'az' => 'Bu gün sayta daxil ol', 'tr' => 'Bugün siteye giriş yap', 'en' => 'Log in to the site today',
        ],
        'watch_movie' => [
            'coins' => 15, 'auto' => true,
            'az' => 'Bir film izlə', 'tr' => 'Bir film izle', 'en' => 'Watch a movie',
        ],
    ];
}

function task_label(array $task): string
{
    return $task[lang()] ?? $task['az'];
}

function user_daily_state(?array $user): array
{
    $daily = is_array($user['daily'] ?? null) ? $user['daily'] : [];

    if (($daily['date'] ?? '') !== today_str()) {
        return ['date' => today_str(), 'tasks' => []];
    }

    return ['date' => $daily['date'], 'tasks' => is_array($daily['tasks'] ?? null) ? $daily['tasks'] : []];
}

function task_done_today(?array $user, string $taskId): bool
{
    return !empty(user_daily_state($user)['tasks'][$taskId]);
}

function task_complete(string $userId, string $taskId): bool
{
    $tasks = daily_tasks();

    if ($userId === '' || !isset($tasks[$taskId])) {
        return false;
    }

    $completedNow = false;

    $saved = json_update(USERS_FILE, function (array $users) use ($userId, $taskId, $tasks, &$completedNow) {
        foreach ($users as &$user) {
            if ((string)($user['id'] ?? '') !== $userId) {
                continue;
            }

            $daily = is_array($user['daily'] ?? null) ? $user['daily'] : [];

            if (($daily['date'] ?? '') !== today_str()) {
                $daily = ['date' => today_str(), 'tasks' => []];
            }

            if (!empty($daily['tasks'][$taskId])) {
                return $users;
            }

            $daily['tasks'][$taskId] = true;
            $user['daily'] = $daily;
            $user['coins'] = max(0, (int)($user['coins'] ?? 0)) + (int)$tasks[$taskId]['coins'];
            $completedNow = true;

            return $users;
        }

        return $users;
    });

    return $saved && $completedNow;
}

function coin_adjust(string $userId, int $amount): bool
{
    if ($userId === '' || $amount === 0) {
        return false;
    }

    $changed = false;

    $saved = json_update(USERS_FILE, function (array $users) use ($userId, $amount, &$changed) {
        foreach ($users as &$user) {
            if ((string)($user['id'] ?? '') === $userId) {
                $user['coins'] = max(0, (int)($user['coins'] ?? 0) + $amount);
                $changed = true;

                return $users;
            }
        }

        return $users;
    });

    return $saved && $changed;
}

/*
|--------------------------------------------------------------------------
| FİLM KİLİDİ
|--------------------------------------------------------------------------
*/

function user_has_unlocked(?array $user, string $movieId): bool
{
    if ($user === null) {
        return false;
    }

    return in_array($movieId, (array)($user['unlocked'] ?? []), true);
}

/** @return array{0: bool, 1: string} [uğur, xəta kodu] */
function unlock_movie(string $userId, string $movieId, int $price): array
{
    if ($price <= 0) {
        return [true, ''];
    }

    $result = [false, 'insufficient_balance'];

    json_update(USERS_FILE, function (array $users) use ($userId, $movieId, $price, &$result) {
        foreach ($users as &$user) {
            if ((string)($user['id'] ?? '') !== $userId) {
                continue;
            }

            if (in_array($movieId, (array)($user['unlocked'] ?? []), true)) {
                $result = [true, ''];
                return $users;
            }

            $balance = max(0, (int)($user['coins'] ?? 0));

            if ($balance < $price) {
                return $users;
            }

            $user['coins'] = $balance - $price;
            $user['unlocked'] = array_values(array_unique(array_merge((array)($user['unlocked'] ?? []), [$movieId])));
            $result = [true, ''];

            return $users;
        }

        return $users;
    });

    return $result;
}

/*
|--------------------------------------------------------------------------
| İZLƏMƏ SİYAHISI ("Siyahım")
|--------------------------------------------------------------------------
*/

function watchlist_toggle(string $userId, string $movieId): bool
{
    $nowIn = false;

    $saved = json_update(USERS_FILE, function (array $users) use ($userId, $movieId, &$nowIn) {
        foreach ($users as &$user) {
            if ((string)($user['id'] ?? '') !== $userId) {
                continue;
            }

            $list = (array)($user['watchlist'] ?? []);

            if (in_array($movieId, $list, true)) {
                $list = array_values(array_diff($list, [$movieId]));
                $nowIn = false;
            } else {
                $list[] = $movieId;
                $nowIn = true;
            }

            $user['watchlist'] = array_values(array_unique($list));

            return $users;
        }

        return $users;
    });

    return $saved && $nowIn;
}
