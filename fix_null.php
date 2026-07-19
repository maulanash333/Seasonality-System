<?php
$file = "resources/views/modules/hpp/overhead.blade.php";
$code = file_get_contents($file);
$old = '{{ $t->hpp_category_id ? $t->category->name : \'-\' }}';
$new = '{{ $t->hpp_category_id ? ($t->category->name ?? "Kategori dihapus") : "-" }}';
$code = str_replace($old, $new, $code);
file_put_contents($file, $code);
echo "Done\n";
