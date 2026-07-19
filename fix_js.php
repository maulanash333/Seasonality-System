<?php
$file = "resources/views/modules/cogs/recipe-form.blade.php";
$code = file_get_contents($file);
$old = "function saveAllMenus() {
    if (!parsedAllData) return;
    const btn = document.getElementById('saveAllBtn');
    btn.textContent = 'Menyimpan...';
    btn.disabled = true;
    const fd = new FormData();
    fd.append('data', JSON.stringify(parsedAllData));
    fd.append('_token', '{{ csrf_token() }}');
    fetch('{{ route(\"cogs.recipes.save-all\") }}', { method: 'POST', credentials: 'same-origin', body: fd })
    .then(r => r.json())
    .then(j => {
        if (j.success) { window.location.href = '{{ route(\"cogs.recipes\") }}'; }
        else { alert('Error: ' + j.error); btn.textContent = 'Simpan Semua Menu'; btn.disabled = false; }
    })
    .catch(e => { alert('Error: ' + e.message); btn.textContent = 'Simpan Semua Menu'; btn.disabled = false; });
}";
$new = "function saveAllMenus() {
    if (!parsedAllData) return;
    document.getElementById('saveAllData').value = JSON.stringify(parsedAllData);
    document.getElementById('saveAllForm').submit();
}";
$pos = strpos($code, $old);
if ($pos === false) { echo "not found\n"; exit(1); }
$code = substr_replace($code, $new, $pos, strlen($old));
file_put_contents($file, $code);
echo "Done\n";
