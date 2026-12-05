<?php
declare(strict_types=1);

/**
 * Content loading. All texts and data live in content/*.json so the owner can add
 * items without touching code (FR-14). Keys starting with "_" are metadata
 * (author, licence, notes) and are never rendered.
 */

function load_json(string $path): array
{
    static $cache = [];
    if (isset($cache[$path])) {
        return $cache[$path];
    }
    if (!is_file($path)) {
        error_log("[content] missing file {$path}");
        return $cache[$path] = [];
    }
    $data = json_decode((string) file_get_contents($path), true);
    if (!is_array($data)) {
        error_log("[content] invalid JSON in {$path}: " . json_last_error_msg());
        return $cache[$path] = [];
    }
    return $cache[$path] = $data;
}

function content(string $name): array
{
    return load_json(ROOT . '/content/' . $name . '.json');
}

/**
 * An item is publishable when none of its visible strings contains TODO_FILL or
 * TODO_VERIFY. In 'dev' env everything is shown (with a dashed outline) so gaps are
 * visible; in production unfinished items are hidden, never shown as placeholders.
 */
function has_todo($value): bool
{
    if (is_string($value)) {
        return str_contains($value, 'TODO_FILL') || str_contains($value, 'TODO_VERIFY');
    }
    if (is_array($value)) {
        foreach ($value as $k => $v) {
            if (is_string($k) && str_starts_with($k, '_')) {
                continue;
            }
            if (has_todo($v)) {
                return true;
            }
        }
    }
    return false;
}

function publishable($item): bool
{
    return is_dev() || !has_todo($item);
}

/** Publishable items of a list inside a content file. */
function items(string $name, string $key = 'items'): array
{
    $list = content($name)[$key] ?? [];
    return array_values(array_filter($list, 'publishable'));
}

/** Extra class for items that are only visible because env=dev. */
function todo_class($item): string
{
    return has_todo($item) ? ' is-todo' : '';
}

/** Public manifest (in git) + private manifest (inside the denied, git-ignored private_store/). */
function all_photos(): array
{
    $private = load_json(rtrim((string) cfg('private_dir', ROOT . '/private_store'), '/') . '/photos.private.json')['photos'] ?? [];
    return array_merge(content('photos')['photos'] ?? [], $private);
}

/** Find a photo in the manifests by id. */
function photo(string $id): ?array
{
    foreach (all_photos() as $p) {
        if (($p['id'] ?? '') === $id) {
            return $p;
        }
    }
    return null;
}
