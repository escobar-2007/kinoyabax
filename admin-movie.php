<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$editId = input_str($_GET, 'id');
$existing = $editId !== '' ? movie_find($editId) : null;

$fetched = null;
$fetchError = '';
$saveError = '';

// 1) Archive.org-dan metadata çəkmə (sadəcə oxuma, heç nə yazmır).
if (input_str($_GET, 'fetch') === '1') {
    $identifier = input_str($_GET, 'identifier');
    $fetched = archive_fetch_metadata($identifier);

    if ($fetched === null) {
        $fetchError = 'Bu identifikator ilə Archive.org-da heç nə tapılmadı, ya da əlaqə qurula bilmədi.';
    }
}

// 2) Yadda saxlama.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $saveError = 'Təhlükəsizlik yoxlaması uğursuz oldu.';
    } else {
        $titleAz = input_str($_POST, 'title_az');
        $category = input_str($_POST, 'category');

        if ($titleAz === '' || !isset(movie_categories()[$category])) {
            $saveError = 'Başlıq (AZ) və kateqoriya mütləqdir.';
        } else {
            $id = $editId !== '' ? $editId : bin2hex(random_bytes(8));

            $entry = [
                'id' => $id,
                'title' => [
                    'az' => $titleAz,
                    'tr' => input_str($_POST, 'title_tr') ?: $titleAz,
                    'en' => input_str($_POST, 'title_en') ?: $titleAz,
                ],
                'description' => [
                    'az' => input_str($_POST, 'description_az'),
                    'tr' => input_str($_POST, 'description_tr') ?: input_str($_POST, 'description_az'),
                    'en' => input_str($_POST, 'description_en') ?: input_str($_POST, 'description_az'),
                ],
                'category' => $category,
                'year' => input_str($_POST, 'year'),
                'poster' => input_str($_POST, 'poster'),
                'embed_url' => input_str($_POST, 'embed_url'),
                'video_path' => input_str($_POST, 'video_path'),
                'license' => input_str($_POST, 'license', 'unknown'),
                'license_url' => input_str($_POST, 'license_url'),
                'license_note' => input_str($_POST, 'license_note'),
                'coin_price' => max(0, (int)input_str($_POST, 'coin_price', '0')),
                'featured' => isset($_POST['featured']),
                'created_at' => $existing['created_at'] ?? date('c'),
            ];

            if (movie_save($entry)) {
                header('Location: /admin.php');
                exit;
            }

            $saveError = 'Yadda saxlanılmadı.';
        }
    }
}

// Formu doldurmaq üçün: redaktədirsə mövcud film, çəkilibsə fetch nəticəsi, yoxsa boş.
$form = $existing ?? [];

if ($fetched !== null) {
    $form = array_merge($form, [
        'title' => ['az' => $fetched['title'], 'tr' => $fetched['title'], 'en' => $fetched['title']],
        'description' => ['az' => $fetched['description'], 'tr' => $fetched['description'], 'en' => $fetched['description']],
        'poster' => $fetched['poster'],
        'embed_url' => $fetched['embed_url'],
        'year' => $fetched['year'],
        'license_url' => $fetched['license_url'],
    ]);
}

function form_val(array $form, string $field, string $lang = ''): string
{
    $value = $form[$field] ?? '';

    if ($lang !== '' && is_array($value)) {
        return (string)($value[$lang] ?? '');
    }

    return is_array($value) ? '' : (string)$value;
}

$pageTitle = ($existing ? 'Film redaktə' : 'Yeni film') . ' — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="kb-section" style="max-width:760px;">
    <h1><?= $existing ? 'Film redaktə et' : 'Yeni film əlavə et' ?></h1>
    <a href="/admin.php">← Admin panelə qayıt</a>

    <?php if (!$existing): ?>
        <div class="kb-panel" style="margin-top:16px;">
            <h3>1-ci addım: Archive.org-dan çək (ixtiyari)</h3>
            <p>Archive.org identifikatorunu yaz (məs. <code>night_of_the_living_dead</code>) — başlıq, təsvir, poster və video linki avtomatik doldurulacaq. İstəsən bunu ötürüb aşağıdakı formu əllə də doldura bilərsən.</p>
            <?php if ($fetchError !== ''): ?><p class="kb-error"><?= h($fetchError) ?></p><?php endif; ?>
            <form method="get" action="/admin-movie.php">
                <input type="hidden" name="fetch" value="1">
                <input name="identifier" placeholder="archive.org identifikatoru" value="<?= h(input_str($_GET, 'identifier')) ?>" style="width:60%;">
                <button type="submit" class="kb-btn kb-btn-small">Məlumatları çək</button>
            </form>
        </div>
    <?php endif; ?>

    <?php if ($saveError !== ''): ?><p class="kb-error"><?= h($saveError) ?></p><?php endif; ?>

    <form method="post" class="kb-panel" style="margin-top:16px;display:flex;flex-direction:column;gap:10px;">
        <?= csrf_field() ?>

        <label>Başlıq (AZ) *<input name="title_az" required value="<?= h(form_val($form, 'title', 'az')) ?>"></label>
        <label>Başlıq (TR)<input name="title_tr" value="<?= h(form_val($form, 'title', 'tr')) ?>"></label>
        <label>Başlıq (EN)<input name="title_en" value="<?= h(form_val($form, 'title', 'en')) ?>"></label>

        <label>Təsvir (AZ)<textarea name="description_az" rows="3"><?= h(form_val($form, 'description', 'az')) ?></textarea></label>
        <label>Təsvir (TR)<textarea name="description_tr" rows="3"><?= h(form_val($form, 'description', 'tr')) ?></textarea></label>
        <label>Təsvir (EN)<textarea name="description_en" rows="3"><?= h(form_val($form, 'description', 'en')) ?></textarea></label>

        <label>Kateqoriya *
            <select name="category" required>
                <option value="">— seç —</option>
                <?php foreach (movie_categories() as $key => $label): ?>
                    <option value="<?= h($key) ?>" <?= ($existing['category'] ?? '') === $key ? 'selected' : '' ?>>
                        <?= h($label['az']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>İl<input name="year" value="<?= h(form_val($form, 'year')) ?>"></label>

        <label>Poster URL<input name="poster" value="<?= h(form_val($form, 'poster')) ?>"></label>

        <label>Archive.org embed linki (iframe üçün)<input name="embed_url" value="<?= h(form_val($form, 'embed_url')) ?>" placeholder="https://archive.org/embed/..."></label>

        <label>Və ya öz serverindəki video yolu (FTP ilə uploads/movies/ içinə atdığın fayl)
            <input name="video_path" value="<?= h(form_val($form, 'video_path')) ?>" placeholder="uploads/movies/film.mp4">
        </label>

        <label>Lisenziya
            <select name="license">
                <?php foreach (license_types() as $key => $info): ?>
                    <option value="<?= h($key) ?>" <?= ($existing['license'] ?? 'unknown') === $key ? 'selected' : '' ?>>
                        <?= h($info['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <p class="kb-hint">⚠️ "CC BY-NC" və "Naməlum" seçimləri reklamlı/coinli saytda göstərmək üçün risklidir — yalnız öz icazən olduğuna əminsənsə istifadə et.</p>

        <label>Lisenziya linki<input name="license_url" value="<?= h(form_val($form, 'license_url')) ?>"></label>
        <label>Qeyd (icazə kimdən, nə vaxt alınıb və s.)<textarea name="license_note" rows="2"><?= h(form_val($form, 'license_note')) ?></textarea></label>

        <label>Coin qiyməti (0 = pulsuz)<input type="number" name="coin_price" min="0" value="<?= (int)($existing['coin_price'] ?? 0) ?>"></label>

        <label><input type="checkbox" name="featured" <?= !empty($existing['featured']) ? 'checked' : '' ?>> Ana səhifədə hero (böyük banner) kimi göstər</label>

        <button type="submit" class="kb-btn">Yadda saxla</button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
