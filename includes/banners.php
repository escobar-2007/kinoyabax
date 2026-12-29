<?php
declare(strict_types=1);

define('BANNERS_FILE', DATA_DIR . '/banners.json');

function banners_file(): string
{
    return BANNERS_FILE;
}

function banner_all(): array
{
    return array_values(array_filter(load_json(BANNERS_FILE, []), 'is_array'));
}

function banner_active(): array
{
    return array_values(array_filter(banner_all(), fn($b) => !empty($b['active'])));
}

function banner_save(array $entry): bool
{
    return json_update(BANNERS_FILE, function (array $banners) use ($entry) {
        foreach ($banners as $index => $b) {
            if ((string)($b['id'] ?? '') === (string)$entry['id']) {
                $banners[$index] = $entry;
                return $banners;
            }
        }
        $banners[] = $entry;
        return $banners;
    });
}

function banner_delete(string $id): bool
{
    $found = false;

    $saved = json_update(BANNERS_FILE, function (array $banners) use ($id, &$found) {
        return array_values(array_filter($banners, function ($b) use ($id, &$found) {
            if ((string)($b['id'] ?? '') === $id) {
                $found = true;
                return false;
            }
            return true;
        }));
    });

    return $saved && $found;
}

function render_random_banner(): string
{
    $active = banner_active();

    if (!$active) {
        return '';
    }

    $banner = $active[array_rand($active)];
    $image = (string)($banner['image'] ?? '');
    $link = (string)($banner['link'] ?? '#');

    if ($image === '') {
        return '';
    }

    return '<a class="kb-banner" href="' . h($link) . '" target="_blank" rel="noopener noreferrer nofollow sponsored">'
        . '<img src="' . h($image) . '" alt="Reklam" loading="lazy">'
        . '</a>';
}
