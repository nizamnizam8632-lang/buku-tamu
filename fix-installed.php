<?php

$file = __DIR__ . '/vendor/composer/installed.json';

$data = json_decode(
    file_get_contents($file),
    true,
    512,
    JSON_THROW_ON_ERROR
);

$filter = static function (array $packages): array {
    return array_values(array_filter(
        $packages,
        static fn ($p) =>
            ($p['name'] ?? '') !== 'phpoffice/phpspreadsheet'
    ));
};

if (isset($data['packages']) && is_array($data['packages'])) {
    $data['packages'] = $filter($data['packages']);
} elseif (array_is_list($data)) {
    $data = $filter($data);
} else {
    exit("Format installed.json tidak dikenali.\n");
}

file_put_contents(
    $file,
    json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
    ) . PHP_EOL
);

echo "Catatan PhpSpreadsheet lama dihapus.\n";