<?php
$file = "resources/views/modules/cogs/recipe-form.blade.php";
$code = file_get_contents($file);
$old = '</form>

<script>';
$new = '</form>

<form method="POST" action="{{ route("cogs.recipes.save-all") }}" id="saveAllForm" style="display:none">
    @csrf
    <input type="hidden" name="data" id="saveAllData">
</form>

<script>';
$pos = strpos($code, $old);
if ($pos === false) die("not found\n");
$code = substr_replace($code, $new, $pos, strlen($old));
file_put_contents($file, $code);
echo "Done\n";
