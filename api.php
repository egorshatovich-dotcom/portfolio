<?php
// API портфолио: загрузка/удаление работ и сохранение профиля.
// Работает на обычном PHP-хостинге или локально: php -S 127.0.0.1:8080
declare(strict_types=1);

const WORKS_FILE  = __DIR__ . '/js/works.js';
const CONFIG_FILE = __DIR__ . '/js/config.js';
const UPLOAD_DIR  = __DIR__ . '/works/uploads';
const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
const MAX_FILE_SIZE = 15 * 1024 * 1024; // 15 МБ на файл
const MAX_SLIDES = 30;
const CATEGORIES = ['business', 'product', 'study'];

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(bool $ok, $data = null, int $code = 200): void {
    http_response_code($code);
    echo json_encode($ok ? ['ok' => true, 'data' => $data] : ['ok' => false, 'error' => (string)$data], JSON_UNESCAPED_UNICODE);
    exit;
}

function read_js_json(string $file, string $marker): array {
    if (!is_file($file)) return [];
    $raw = file_get_contents($file);
    $pos = strpos($raw, $marker);
    if ($pos === false) return [];
    $json = trim(substr($raw, $pos + strlen($marker)));
    $json = rtrim($json, "; \t\r\n");
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function write_js_json(string $file, string $marker, string $comment, $data): void {
    $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;
    $content = $comment . "\n" . $marker . " " . json_encode($data, $flags) . ";\n";
    if (file_put_contents($file, $content, LOCK_EX) === false) {
        respond(false, 'Не удалось записать файл ' . basename($file) . '. Проверьте права на папку.', 500);
    }
}

function clean_str($v, int $max = 400): string {
    $v = trim((string)$v);
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v);
    return mb_substr((string)$v, 0, $max);
}

$jsonInput = null;
if (strpos((string)($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') !== false) {
    $decoded = json_decode((string)file_get_contents('php://input'), true);
    if (is_array($decoded)) $jsonInput = $decoded;
}
$action = $_POST['action'] ?? $_GET['action'] ?? ($jsonInput['action'] ?? '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $action !== '') {
    respond(false, 'Только POST-запросы.', 405);
}

switch ($action) {

    case 'add_work': {
        $title = clean_str($_POST['title'] ?? '', 160);
        if ($title === '') respond(false, 'Укажите название работы.');
        $category = clean_str($_POST['category'] ?? 'business', 20);
        if (!in_array($category, CATEGORIES, true)) $category = 'business';
        $year = clean_str($_POST['year'] ?? '', 10);
        $description = clean_str($_POST['description'] ?? '', 1200);
        $caseTask = clean_str($_POST['task'] ?? '', 300);
        $caseSolution = clean_str($_POST['solution'] ?? '', 300);
        $caseResult = clean_str($_POST['result'] ?? '', 300);

        $tagsRaw = clean_str($_POST['tags'] ?? '', 200);
        $tags = [];
        foreach (preg_split('/[,;\n]+/u', $tagsRaw) as $t) {
            $t = clean_str($t, 30);
            if ($t !== '') $tags[] = $t;
            if (count($tags) >= 8) break;
        }

        $files = $_FILES['slides'] ?? null;
        if (!$files || !isset($files['name']) || !is_array($files['name'])) {
            respond(false, 'Добавьте хотя бы один слайд (изображение).');
        }
        if (count($files['name']) > MAX_SLIDES) {
            respond(false, 'Слишком много слайдов за раз: максимум ' . MAX_SLIDES . '.');
        }

        if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0775, true)) {
            respond(false, 'Не удалось создать папку works/uploads.', 500);
        }

        $captions = $_POST['captions'] ?? [];
        $id = 'w' . base_convert((string)time(), 10, 36) . bin2hex(random_bytes(3));
        $slides = [];
        $savedPaths = [];
        $n = 0;

        for ($i = 0; $i < count($files['name']); $i++) {
            $err = $files['error'][$i] ?? UPLOAD_ERR_NO_FILE;
            if ($err === UPLOAD_ERR_NO_FILE) continue;
            if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                foreach ($savedPaths as $p) @unlink($p);
                respond(false, 'Файл «' . clean_str($files['name'][$i], 80) . '» больше допустимого размера (проверьте настройки PHP upload_max_filesize / post_max_size).');
            }
            if ($err !== UPLOAD_ERR_OK) {
                foreach ($savedPaths as $p) @unlink($p);
                respond(false, 'Ошибка загрузки файла №' . ($i + 1) . ' (код ' . $err . ').');
            }
            $size = (int)$files['size'][$i];
            if ($size <= 0 || $size > MAX_FILE_SIZE) {
                foreach ($savedPaths as $p) @unlink($p);
                respond(false, 'Файл «' . clean_str($files['name'][$i], 80) . '» больше 15 МБ. Сожмите изображение и повторите.');
            }
            $ext = strtolower(pathinfo((string)$files['name'][$i], PATHINFO_EXTENSION));
            if (!in_array($ext, ALLOWED_EXT, true)) {
                foreach ($savedPaths as $p) @unlink($p);
                respond(false, 'Формат файла «' . $ext . '» не поддерживается. Можно: JPG, PNG, WebP, GIF.');
            }
            $info = @getimagesize($files['tmp_name'][$i]);
            if ($info === false) {
                foreach ($savedPaths as $p) @unlink($p);
                respond(false, 'Файл «' . clean_str($files['name'][$i], 80) . '» не похож на изображение.');
            }
            $n++;
            $filename = $id . '-' . $n . '.' . $ext;
            $dest = UPLOAD_DIR . '/' . $filename;
            if (!move_uploaded_file($files['tmp_name'][$i], $dest)) {
                foreach ($savedPaths as $p) @unlink($p);
                respond(false, 'Не удалось сохранить файл на сервере.', 500);
            }
            $savedPaths[] = $dest;
            $caption = clean_str(is_array($captions) ? ($captions[$i] ?? '') : '', 80);
            $slides[] = ['src' => 'works/uploads/' . $filename, 'caption' => $caption];
        }

        if (!$slides) respond(false, 'Добавьте хотя бы один слайд (изображение).');

        $works = read_js_json(WORKS_FILE, 'window.PORTFOLIO_WORKS =');
        $work = [
            'id' => $id,
            'title' => $title,
            'category' => $category,
            'tags' => $tags,
            'year' => $year,
            'demo' => false,
            'description' => $description,
            'slides' => $slides,
        ];
        if ($caseTask !== '' || $caseSolution !== '' || $caseResult !== '') {
            $work['task'] = $caseTask;
            $work['solution'] = $caseSolution;
            $work['result'] = $caseResult;
        }
        array_unshift($works, $work);
        write_js_json(WORKS_FILE, 'window.PORTFOLIO_WORKS =',
            '// Список работ. Обновляется автоматически через admin.html, при ручном редактировании — по образцу.',
            $works);
        respond(true, $work);
    }

    case 'delete_work': {
        $id = clean_str($_POST['id'] ?? '', 40);
        if ($id === '') respond(false, 'Не указан идентификатор работы.');
        $works = read_js_json(WORKS_FILE, 'window.PORTFOLIO_WORKS =');
        $found = null;
        foreach ($works as $i => $w) {
            if (($w['id'] ?? '') === $id) { $found = $w; unset($works[$i]); break; }
        }
        if ($found === null) respond(false, 'Работа не найдена.', 404);
        foreach (($found['slides'] ?? []) as $s) {
            $src = (string)($s['src'] ?? '');
            if (strpos($src, 'works/uploads/') === 0) {
                $path = __DIR__ . '/' . $src;
                if (is_file($path)) @unlink($path);
            }
        }
        $works = array_values($works);
        write_js_json(WORKS_FILE, 'window.PORTFOLIO_WORKS =',
            '// Список работ. Обновляется автоматически через admin.html, при ручном редактировании — по образцу.',
            $works);
        respond(true, ['id' => $id]);
    }

    case 'save_profile': {
        $input = $jsonInput ?? $_POST;
        $cfg = read_js_json(CONFIG_FILE, 'window.PORTFOLIO_CONFIG =');

        $strFields = ['name' => 60, 'role' => 80, 'tagline' => 300, 'about' => 1200, 'telegram' => 60, 'email' => 80, 'location' => 120];
        foreach ($strFields as $f => $max) {
            if (array_key_exists($f, $input)) $cfg[$f] = clean_str($input[$f], $max);
        }
        if (($cfg['name'] ?? '') === '') $cfg['name'] = 'Ваше имя';
        if (($cfg['telegram'] ?? '') !== '' && $cfg['telegram'][0] !== '@') $cfg['telegram'] = '@' . ltrim($cfg['telegram'], '@');
        if (($cfg['email'] ?? '') !== '' && !filter_var($cfg['email'], FILTER_VALIDATE_EMAIL)) {
            respond(false, 'E-mail указан неверно.');
        }
        if (isset($input['stats']) && is_array($input['stats'])) {
            $stats = [];
            foreach (array_slice($input['stats'], 0, 4) as $s) {
                $value = clean_str($s['value'] ?? '', 20);
                $label = clean_str($s['label'] ?? '', 40);
                if ($value !== '' || $label !== '') $stats[] = ['value' => $value, 'label' => $label];
            }
            $cfg['stats'] = $stats;
        }
        write_js_json(CONFIG_FILE, 'window.PORTFOLIO_CONFIG =',
            '// Данные профиля. Можно менять вручную здесь или на странице admin.html (вкладка «Профиль»).',
            $cfg);
        respond(true, $cfg);
    }

    default:
        respond(false, 'Неизвестное действие.', 400);
}
