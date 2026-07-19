<?php
$file = "resources/views/modules/hpp/dashboard.blade.php";
$code = file_get_contents($file);

$old = "📥 Export";
$pos = strpos($code, $old);
if ($pos === false) { echo "not found\n"; exit(1); }

// Get the full <a> tag
$start = strrpos(substr($code, 0, $pos), "<a");
$end = strpos($code, "</a>", $pos) + 4;
$oldTag = substr($code, $start, $end - $start);

$newTag = '<a href="{{ route("hpp.export") }}" class="btn-secondary" style="padding:8px 16px;font-size:12px">Export</a>
            <form method="POST" action="{{ route("hpp.delete-report") }}" onsubmit="return confirm(\'Hapus laporan {{ $month }}/{{ $year }}?\')" style="display:inline">
                @csrf @method("DELETE")
                <input type="hidden" name="year" value="{{ $year }}">
                <input type="hidden" name="month" value="{{ $month }}">
                <button type="submit" class="btn-secondary" style="padding:8px 16px;font-size:12px;background:#c0392b">Hapus</button>
            </form>';

$code = substr_replace($code, $newTag, $start, $end - $start);
file_put_contents($file, $code);
echo "Done\n";
