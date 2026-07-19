<?php
$file = 'app/Http/Controllers/CogsController.php';
$code = file_get_contents($file);

// Find the old parsing section - the entire foreach block
$start = strpos($code, '$grouped = [];');
$end = strpos($code, 'return response()->json([', $start);
if ($start === false || $end === false) { die("Could not find markers\n"); }

$before = substr($code, 0, $start);
$after = substr($code, $end);

$newSection = <<<'NEWCODE'
$grouped = [];
$currentMenu = null;
$headerWords = ['menu','resep','nama menu','name','recipe','bahan','ingredient','qty','jumlah','gramasi'];

// Check if multi-column format (Bahan | Qty | Satuan)
$isMultiCol = false;
if (!empty($rows) && count($rows[0]) >= 3) {
    foreach ($rows as $r) {
        if (!empty($r[1] ?? '') && is_numeric(str_replace([',', '.'], '', $r[1]))) {
            $isMultiCol = true; break;
        }
    }
}

foreach ($rows as $row) {
    if ($isMultiCol) {
        $colA = trim($row[0] ?? '');
        $colB = trim($row[1] ?? '');
        $colC = trim(strtolower($row[2] ?? ''));
        if (empty($colA)) continue;

        if (!empty($colB) && is_numeric(str_replace([',', '.'], '', $colB))) {
            if ($currentMenu) {
                $qty = (float) str_replace([',', ' '], '', $colB);
                $u = $colC;
                if ($u === 'kg') $qty *= 1000;
                if (in_array($u, ['liter','ltr','l'])) $qty *= 1000;
                if ($qty > 0) {
                    $sn = strtolower(trim($colA));
                    $found = $lookup[$sn] ?? null;
                    if (!$found) $found = $lookup[strtolower($aliases[$sn] ?? '')] ?? null;
                    if (!$found) foreach ($lookup as $k => $v) { if (str_contains($k, $sn) || str_contains($sn, $k)) { $found = $v; break; } }
                    if (!$found) foreach ($aliases as $key => $val) { if ((str_contains($sn, $key) || str_contains($key, $sn)) && isset($lookup[strtolower($val)])) { $found = $lookup[strtolower($val)]; break; } }
                    $grouped[$currentMenu][] = ['ingredient_name'=>$colA,'qty_grams'=>$qty,'ingredient_id'=>$found?->id,'price_per_gram'=>(float)($found->price_per_gram??0),'found'=>$found!==null];
                }
            }
        } else {
            $currentMenu = $colA;
            if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
        }
    } else {
        // Single-column dash format
        $cell = trim($row[0] ?? '');
        if (empty($cell)) { $currentMenu = null; continue; }
        if (in_array(strtolower($cell), $headerWords)) continue;
        if ($cell[0] === '-' || $cell[0] === '–' || $cell[0] === '—') {
            $line = ltrim($cell, '-–— ');
            $ingName = ''; $qty = 0;
            if (preg_match('/^(.+?)\s+([\d.,]+)\s*(gr|gram|g|ml|l|liter|kg|pcs|buah|butir|ons)?\s*$/i', $line, $m)) {
                $ingName = trim($m[1]); $qty = (float) str_replace([',', ' '], '', $m[2]);
                $u = strtolower($m[3] ?? '');
                if ($u === 'kg') $qty *= 1000;
                if (in_array($u, ['liter','ltr','l'])) $qty *= 1000;
            } elseif (preg_match('/^(\D+?)([\d.,]+)\s*(gr|gram|g|ml|l|kg)?\s*$/i', $line, $m)) {
                $ingName = trim($m[1]); $qty = (float) str_replace([',', ' '], '', $m[2]);
                $u = strtolower($m[3] ?? '');
                if ($u === 'kg') $qty *= 1000;
            } else {
                $parts = preg_split('/\s+/', $line);
                if (count($parts) >= 2) { $qty = (float) preg_replace('/[^0-9.]/', '', end($parts)); $ingName = trim(implode(' ', array_slice($parts, 0, -1))); }
            }
            if (!empty($ingName) && $qty > 0 && $currentMenu) {
                $sn = strtolower(trim($ingName));
                $found = null;
                if (isset($aliases[$sn]) && isset($lookup[strtolower($aliases[$sn])])) $found = $lookup[strtolower($aliases[$sn])];
                if (!$found && isset($lookup[$sn])) $found = $lookup[$sn];
                if (!$found) foreach ($lookup as $k => $v) { if (str_contains($k, $sn) || str_contains($sn, $k)) { $found = $v; break; } }
                if (!$found) foreach ($aliases as $key => $val) { if ((str_contains($sn, $key) || str_contains($key, $sn)) && isset($lookup[strtolower($val)])) { $found = $lookup[strtolower($val)]; break; } }
                $grouped[$currentMenu][] = ['ingredient_name'=>$ingName,'qty_grams'=>$qty,'ingredient_id'=>$found?->id,'price_per_gram'=>(float)($found->price_per_gram??0),'found'=>$found!==null];
            }
        } else {
            $currentMenu = $cell;
            if (!isset($grouped[$currentMenu])) $grouped[$currentMenu] = [];
        }
    }
}
NEWCODE;

$newCode = $before . $newSection . $after;
file_put_contents($file, $newCode);
echo "File updated.\n";
passthru('php -l ' . $file . ' 2>&1');
