<?php
declare(strict_types=1);

define('MOVIES_FILE', DATA_DIR . '/movies.json');

function movies_file(): string
{
    return MOVIES_FILE;
}

function movie_categories(): array
{
    return [
        'drama' => ['az' => 'Drama', 'tr' => 'Dram', 'en' => 'Drama'],
        'komediya' => ['az' => 'Komediya', 'tr' => 'Komedi', 'en' => 'Comedy'],
        'macera' => ['az' => 'Macəra', 'tr' => 'Macera', 'en' => 'Adventure'],
        'qorxu' => ['az' => 'Qorxu', 'tr' => 'Korku', 'en' => 'Horror'],
        'senedli' => ['az' => 'Sənədli', 'tr' => 'Belgesel', 'en' => 'Documentary'],
        'ailə' => ['az' => 'Ailə', 'tr' => 'Aile', 'en' => 'Family'],
        'qisa' => ['az' => 'Qısametrajlı', 'tr' => 'Kısa film', 'en' => 'Short film'],
        'animasiya' => ['az' => 'Animasiya', 'tr' => 'Animasyon', 'en' => 'Animation'],
    ];
}

function category_label(string $key): string
{
    $cat = movie_categories()[$key] ?? null;

    return $cat ? ($cat[lang()] ?? $cat['az']) : $key;
}

// Lisenziya növləri — reklamlı/coinli saytda göstərmək üçün risk səviyyəsi fərqlidir.
function license_types(): array
{
    return [
        'public-domain' => ['label' => 'İctimai sahə (public domain)', 'risky' => false],
        'cc0' => ['label' => 'CC0', 'risky' => false],
        'cc-by' => ['label' => 'CC BY', 'risky' => false],
        'cc-by-sa' => ['label' => 'CC BY-SA', 'risky' => false],
        'cc-by-nc' => ['label' => 'CC BY-NC (QEYRI-KOMMERSİYA)', 'risky' => true],
        'permission' => ['label' => 'Müəllifdən yazılı icazə var', 'risky' => false],
        'unknown' => ['label' => 'Naməlum / yoxlanmayıb', 'risky' => true],
    ];
}

function movie_all(): array
{
    return array_values(array_filter(load_json(MOVIES_FILE, []), 'is_array'));
}

function movie_find(string $id): ?array
{
    foreach (movie_all() as $movie) {
        if ((string)($movie['id'] ?? '') === $id) {
            return $movie;
        }
    }

    return null;
}

function movie_by_category(string $category): array
{
    return array_values(array_filter(movie_all(), fn($m) => (string)($m['category'] ?? '') === $category));
}

function movie_save(array $entry): bool
{
    return json_update(MOVIES_FILE, function (array $movies) use ($entry) {
        foreach ($movies as $index => $movie) {
            if ((string)($movie['id'] ?? '') === (string)$entry['id']) {
                $movies[$index] = $entry;
                return $movies;
            }
        }

        $movies[] = $entry;

        return $movies;
    });
}

function render_movie_card(array $movie, ?array $user): string
{
    $id = (string)($movie['id'] ?? '');
    $title = localized($movie, 'title');
    $poster = (string)($movie['poster'] ?? '');
    $price = (int)($movie['coin_price'] ?? 0);
    $locked = $price > 0 && !user_has_unlocked($user, $id);

    $posterHtml = $poster !== ''
        ? '<img src="' . h($poster) . '" alt="" loading="lazy">'
        : '<span class="kb-card-fallback">' . h(mb_substr($title, 0, 1, 'UTF-8')) . '</span>';

    $lockHtml = $locked ? '<span class="kb-card-lock">' . icon('lock') . ' ' . (int)$price . '</span>' : '';

    return '<a class="kb-card" href="/movie.php?id=' . h(rawurlencode($id)) . '">'
        . $posterHtml . $lockHtml
        . '<span class="kb-card-title">' . h($title) . '</span>'
        . '</a>';
}

function movie_delete(string $id): bool
{
    $found = false;

    $saved = json_update(MOVIES_FILE, function (array $movies) use ($id, &$found) {
        $filtered = array_values(array_filter($movies, function ($m) use ($id, &$found) {
            if ((string)($m['id'] ?? '') === $id) {
                $found = true;
                return false;
            }
            return true;
        }));

        return $filtered;
    });

    return $saved && $found;
}

/*
|--------------------------------------------------------------------------
| ARCHIVE.ORG METADATA
|--------------------------------------------------------------------------
| İdentifikator (məs. "night_of_the_living_dead") əsasında başlıq,
| təsvir, poster və embed linkini çəkir. Yalnız oxuma — heç nəyi dəyişmir.
|--------------------------------------------------------------------------
*/

function archive_http_get(string $url): ?string
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 15,
            'header' => "User-Agent: KinoyaBax-Admin/1.0\r\n",
            'ignore_errors' => true,
        ],
    ]);

    $body = @file_get_contents($url, false, $context);

    return ($body === false || $body === '') ? null : $body;
}

function archive_fetch_metadata(string $identifier): ?array
{
    $identifier = trim($identifier);

    if ($identifier === '' || !preg_match('/^[a-zA-Z0-9_.\-]{2,120}$/', $identifier)) {
        return null;
    }

    $raw = archive_http_get('https://archive.org/metadata/' . rawurlencode($identifier));

    if ($raw === null) {
        return null;
    }

    $data = json_decode($raw, true);

    if (!is_array($data) || empty($data['metadata'])) {
        return null;
    }

    $meta = (array)$data['metadata'];
    $title = is_array($meta['title'] ?? null) ? (string)reset($meta['title']) : (string)($meta['title'] ?? $identifier);
    $descRaw = $meta['description'] ?? '';
    $description = is_array($descRaw) ? implode(' ', array_map('strval', $descRaw)) : (string)$descRaw;
    $description = trim(strip_tags($description));
    $licenseUrl = (string)($meta['licenseurl'] ?? '');
    $year = (string)($meta['year'] ?? substr((string)($meta['date'] ?? ''), 0, 4));

    return [
        'identifier' => $identifier,
        'title' => $title !== '' ? $title : $identifier,
        'description' => $description,
        'license_url' => $licenseUrl,
        'year' => $year,
        'poster' => 'https://archive.org/services/img/' . rawurlencode($identifier),
        'embed_url' => 'https://archive.org/embed/' . rawurlencode($identifier),
    ];
}
