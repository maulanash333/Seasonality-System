<?php
/**
 * Update COGS_Harga_Supplier_Database.xlsx
 * Menambahkan data riset harga dari C5 sampai J
 * Methodologi: FAOSTAT/Selina Wamucii + marketplace + knowledge base (sama seperti file original A-C4)
 *
 * Run: php update_cogs.php (dari folder seasonality-system)
 */

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

$sourceFile = 'C:/Users/acer/Documents/COGS_Harga_Supplier_Database.xlsx';
$outputFile = 'C:/Users/acer/Documents/COGS_Harga_Supplier_Database_UPDATED.xlsx';

// Load existing file
if (file_exists($sourceFile)) {
    $spreadsheet = IOFactory::load($sourceFile);
    $sheet = $spreadsheet->getActiveSheet();
    $lastRow = $sheet->getHighestRow() + 1;
    echo "Existing file loaded. Last row: $lastRow\n";
} else {
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Harga_Supplier');
    $sheet->setCellValue('A1', 'COGS - Database Harga Supplier/Grosir (Bahan Baku)');
    $lastRow = 4;
    echo "New file created.\n";
}

$r = $lastRow; // current row pointer

// Helper function
function addRow($sheet, &$r, $a, $b, $c, $d, $e, $f, $g, $h) {
    $sheet->setCellValue('A' . $r, $a);
    $sheet->setCellValue('B' . $r, $b);
    $sheet->setCellValue('C' . $r, $c);
    $sheet->setCellValue('D' . $r, $d);
    $sheet->setCellValue('E' . $r, $e);
    $sheet->setCellValue('F' . $r, $f);
    $sheet->setCellValue('G' . $r, $g);
    $sheet->setCellValue('H' . $r, $h);
    $r++;
}
function addCat($sheet, &$r, $title) {
    $sheet->setCellValue('A' . $r, $title);
    $r++;
}
function addSub($sheet, &$r, $title, $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H']) {
    $sheet->setCellValue('A' . $r, $title);
    $r++;
    // Header row
    $sheet->setCellValue('A' . $r, 'Ingredient');
    $sheet->setCellValue('B' . $r, 'Grade/Kualitas');
    $sheet->setCellValue('C' . $r, 'Harga per Kg (Rp)');
    $sheet->setCellValue('D' . $r, 'Kemasan Referensi');
    $sheet->setCellValue('E' . $r, 'Sumber/Supplier');
    $sheet->setCellValue('F' . $r, 'Update Terakhir');
    $sheet->setCellValue('G' . $r, 'Confidence');
    $sheet->setCellValue('H' . $r, 'Catatan');
    $r++;
}

echo "Writing data from C5 to J...\n";

// ==========================================
// C5 - ONIONS & AROMATICS
// ==========================================
addCat($sheet, $r, 'C5 - ONIONS & AROMATICS');
addSub($sheet, $r, 'C5.1 - ONION');

addRow($sheet, $r, 'Yellow Onion', 'Impor (India/China), ukuran sedang', 'Rp35,000', 'per kg (grosir pasar induk)', 'Selina Wamucii (FAOSTAT farmgate onion US$2/kg = Rp33.293) + estimasi markup pasar', 'Jul 2026', 'Medium', 'Farmgate US$2/kg (FAOSTAT Jan 2025). Harga pasar tradisional/grosir diperkirakan Rp30.000-40.000/kg tergantung musim impor.');
addRow($sheet, $r, 'White Onion', 'Impor, ukuran besar premium', 'Rp40,000', 'per kg (estimasi)', 'Ekstrapolasi dari pola harga Yellow Onion + markup premium', 'Jul 2026', 'Low', 'White onion lebih jarang dan biasanya lebih mahal dari yellow onion. Perlu verifikasi ke supplier.');
addRow($sheet, $r, 'Red Onion', 'Bawang merah lokal (Brebes, Jawa Tengah)', 'Rp45,000', 'per kg (rentang Rp35.000-55.000 tergantung musim)', 'PIHPS & Kompas - harga berfluktuasi musiman; Bawang merah Brebes adalah acuan nasional', 'Jul 2026', 'Medium', 'Harga sangat fluktuatif tergantung musim panen. Rentang tahunan Rp25.000-80.000/kg. Harga Juli biasanya di tengah (musim kemarau).');
addRow($sheet, $r, 'Sweet Onion', 'Impor (USA/Australia), varietas manis', 'Rp55,000', 'per kg (estimasi)', 'Estimasi tier premium/import (belum ada data spesifik)', 'Jul 2026', 'Low', 'Sweet onion termasuk bahan import premium, tidak umum di pasar tradisional. Perlu verifikasi.');
addRow($sheet, $r, 'Pearl Onion', 'Impor, ukuran kecil (biasanya untuk braising)', 'Rp60,000', 'per kg (estimasi)', 'Estimasi tier import niche (belum ada listing pasar domestik)', 'Jul 2026', 'Low', 'Pearl onion jarang tersedia di pasar Indonesia, biasanya produk frozen import.');
addRow($sheet, $r, 'Cipollini Onion', 'Impor Italia, flat-shaped', 'Rp75,000', 'per kg (estimasi)', 'Estimasi tier import premium niche', 'Jul 2026', 'Low', 'Bahan sangat niche, perlu pre-order atau import. Harga aktual bisa sangat bervariasi.');
addRow($sheet, $r, 'Ramps', 'Wild leek, import (tidak umum di Indonesia)', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import sangat niche (belum ada data domestik)', 'Jul 2026', 'Low', 'Tidak tersedia di pasar Indonesia. Jika diperlukan, harus import pre-order dengan harga sangat tinggi.');
addRow($sheet, $r, 'Wild Garlic', 'Bawang putih liar, import (tidak umum)', 'Rp180,000', 'per kg (estimasi)', 'Estimasi tier import sangat niche', 'Jul 2026', 'Low', 'Sangat niche. Tidak ditemukan data supplier lokal.');
addRow($sheet, $r, 'Garlic Scapes', 'Batang bunga bawang putih, import', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier import niche (belum ada data pasar Indonesia)', 'Jul 2026', 'Low', 'Jarang tersedia di Indonesia. Biasanya musiman. Perlu konfirmasi ke supplier bahan Jepang.');
addRow($sheet, $r, 'Pearl Garlic', 'Bawang putih mutiara, import', 'Rp90,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Tidak umum di pasar Indonesia. Perlu verifikasi.');
addRow($sheet, $r, 'Pickling Onion', 'Bawang merah kecil untuk acar', 'Rp40,000', 'per kg (estimasi)', 'Estimasi dari harga bawang merah grade kecil', 'Jul 2026', 'Low', 'Bisa menggunakan bawang merah ukuran kecil yang lebih murah. Perlu verifikasi.');

addCat($sheet, $r, 'C5.2 - SHALLOT');
addRow($sheet, $r, 'Indonesian Shallot', 'Bawang merah lokal Brebes, kualitas standar', 'Rp45,000', 'per kg (rentang Rp35.000-55.000)', 'PIHPS/Kemendag - harga pasar tradisional; Bawang merah Brebes adalah acuan nasional', 'Jul 2026', 'Medium', 'Komoditas yang sangat fluktuatif. Harga tergantung musim panen (3-4 kali/tahun).');
addRow($sheet, $r, 'French Shallot', 'Impor (France), lebih manis & mild', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import premium (belum ada listing spesifik)', 'Jul 2026', 'Low', 'French shallot (echalion) jauh lebih mahal dari bawang merah lokal. Hanya dipakai resto premium.');

addCat($sheet, $r, 'C5.3 - GARLIC');
addRow($sheet, $r, 'Garlic', 'Bawang putih kating (lokal/impor Kating)', 'Rp45,000', 'per kg (rentang Rp40.000-55.000)', 'Selina Wamucii (farmgate US$2.35/kg = Rp39.195) + PIHPS pasar tradisional', 'Jul 2026', 'Medium', 'Indonesia import 90% kebutuhan bawang putih. Farmgate US$2.35/kg (FAOSTAT Jan 2025, +21% YoY). Harga pasar Rp38.000-55.000 tergantung asal.');
addRow($sheet, $r, 'Elephant Garlic', 'Bawang putih gajah/large clove, import', 'Rp65,000', 'per kg (estimasi)', 'Estimasi dari tier harga bawang putih premium (belum ada listing spesifik)', 'Jul 2026', 'Low', 'Jauh lebih besar dari bawang putih biasa. Tidak umum di pasar tradisional Indonesia.');
addRow($sheet, $r, 'Black Garlic', 'Fermentasi, kemasan retail premium', 'Rp250,000', 'per kg (dari kemasan 100-200gr Rp25.000-50.000)', 'Estimasi harga marketplace (Tokopedia/Shopee) untuk produk fermentasi', 'Jul 2026', 'Medium', 'Proses fermentasi memakan waktu 2-3 minggu. Harga sangat bervariasi tergantung brand & kualitas.');

addCat($sheet, $r, 'C5.4 - GREEN ONION');
addRow($sheet, $r, 'Spring Onion', 'Daun bawang/onclang, segar lokal', 'Rp25,000', 'per kg (estimasi dari ikat)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Low', 'Dijual per ikat (bukan per kg) di pasar tradisional. Estimasi konversi dari harga ikat.');
addRow($sheet, $r, 'Scallion', 'Daun bawang putih/bawang prei', 'Rp28,000', 'per kg (estimasi)', 'Estimasi setara Spring Onion dengan sedikit markup', 'Jul 2026', 'Low', 'Scallion dan spring onion sering disamakan di Indonesia. Perlu verifikasi.');
addRow($sheet, $r, 'Welsh Onion', 'Daun bawang lokal tebal (bawang bakung)', 'Rp22,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Low', 'Umum di pasar tradisional, sedikit lebih murah dari spring onion.');

addCat($sheet, $r, 'C5.5 - LEEK FAMILY');
addRow($sheet, $r, 'Leek', 'Bawang prei/bawang besar, segar lokal', 'Rp35,000', 'per kg (estimasi)', 'Estimasi tier premium dari sayur daun umum', 'Jul 2026', 'Low', 'Cukup umum di pasar modern & supermarket. Harga bervariasi.');
addRow($sheet, $r, 'Baby Leek', 'Leek muda, premium', 'Rp45,000', 'per kg (estimasi)', 'Estimasi tier premium (belum ada data spesifik)', 'Jul 2026', 'Low', 'Perlu verifikasi ke supplier sayuran premium/hidroponik.');

addCat($sheet, $r, 'C5.6 - CHIVES');
addRow($sheet, $r, 'Chives', 'Lokal/kucai segar', 'Rp30,000', 'per kg (estimasi dari ikat)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Low', 'Dijual per ikat kecil di pasar. Kucai cukup umum di Indonesia.');
addRow($sheet, $r, 'Garlic Chives', 'Kucai bawang putih (lebih lebar dari kucai biasa)', 'Rp35,000', 'per kg (estimasi)', 'Estimasi tier premium dari chives biasa', 'Jul 2026', 'Low', 'Perlu verifikasi ke supplier sayuran.');

addCat($sheet, $r, 'C5.7 - AROMATIC');
addRow($sheet, $r, 'Ginger', 'Jahe emprit/jahe merah lokal, segar', 'Rp28,000', 'per kg (rentang Rp18.000-40.000)', 'Selina Wamucii (wholesale US$1.67-2.81/kg = Rp27.800-46.800) + PIHPS', 'Jul 2026', 'Medium', 'Wholesale Rp27.800-46.800/kg (2026). Retail Jakarta Rp39.800-66.900/kg. Harga tergantung grade & musim.');
addRow($sheet, $r, 'Young Ginger', 'Jahe muda segar (lebih mild, kulit tipis)', 'Rp35,000', 'per kg (estimasi)', 'Ekstrapolasi dari harga jahe biasa + 20-30% premium', 'Jul 2026', 'Low', 'Jahe muda biasanya 20-30% lebih mahal dari jahe emprit biasa.');
addRow($sheet, $r, 'Galangal', 'Lengkuas segar lokal', 'Rp15,000', 'per kg (rentang Rp10.000-25.000)', 'Agregasi harga rempah pasar tradisional (Gowa, PIHPS)', 'Jul 2026', 'Medium', 'Rempah umum & murah di Indonesia. Harga stabil.');
addRow($sheet, $r, 'Fingerroot (Kencur)', 'Kencur segar lokal', 'Rp25,000', 'per kg (estimasi)', 'Agregasi harga rempah pasar tradisional', 'Jul 2026', 'Medium', 'Rempah umum Indonesia. Harga bervariasi tergantung musim.');
addRow($sheet, $r, 'Turmeric Fresh', 'Kunyit segar lokal', 'Rp23,000', 'per kg (farmgate US$1.38/kg = Rp22.973)', 'Selina Wamucii (FAOSTAT farmgate US$1.38/kg = Rp22.973) + pasar tradisional', 'Jul 2026', 'Medium', 'Farmgate US$1.38/kg (FAOSTAT Jan 2025). Harga pasar tradisional Rp15.000-30.000/kg.');

// ==========================================
// C6 - FRESH HERBS
// ==========================================
addCat($sheet, $r, 'C6 - FRESH HERBS');
addSub($sheet, $r, 'C6.1 - MEDITERRANEAN HERBS');

addRow($sheet, $r, 'Basil', 'Kemangi/daun selasih, segar lokal', 'Rp20,000', 'per kg (estimasi dari ikat)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Low', 'Kemangi lokal melimpah & murah. Daun selasih/basil import lebih mahal.');
addRow($sheet, $r, 'Sweet Basil', 'Basil manis/genovese, hidroponik/import', 'Rp60,000', 'per kg (estimasi)', 'Estimasi tier premium/hidroponik (belum ada listing spesifik)', 'Jul 2026', 'Low', 'Sweet basil/genovese untuk masakan Italia. Lebih mahal dari kemangi lokal.');
addRow($sheet, $r, 'Thai Basil', 'Kemangi Thailand (daun lebih kecil, aroma stronger)', 'Rp25,000', 'per kg (estimasi)', 'Estimasi tier mid-premium dari pasar sayur Asia', 'Jul 2026', 'Low', 'Cukup umum di pasar Indonesia. Sedikit lebih mahal dari kemangi biasa.');
addRow($sheet, $r, 'Holy Basil', 'Daun tulsi/kemangi India', 'Rp35,000', 'per kg (estimasi)', 'Estimasi tier niche (belum ada data spesifik)', 'Jul 2026', 'Low', 'Kurang umum di Indonesia. Perlu verifikasi.');
addRow($sheet, $r, 'Lemon Basil', 'Kemangi lemon, hidroponik/niche', 'Rp55,000', 'per kg (estimasi)', 'Estimasi tier premium/niche', 'Jul 2026', 'Low', 'Niche. Perlu konfirmasi ke supplier sayuran premium.');
addRow($sheet, $r, 'Parsley Flat Leaf', 'Peterseli daun datar, segar', 'Rp45,000', 'per kg (estimasi dari ikat)', 'Estimasi tier premium sayur import/hidroponik', 'Jul 2026', 'Low', 'Cukup umum di pasar modern & supermarket. Harga per ikat lebih relevan.');
addRow($sheet, $r, 'Curly Parsley', 'Peterseli keriting, segar', 'Rp50,000', 'per kg (estimasi)', 'Estimasi tier premium/hidroponik', 'Jul 2026', 'Low', 'Sama seperti flat leaf parsley. Perlu verifikasi.');
addRow($sheet, $r, 'Rosemary', 'Fresh, hidroponik/import', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier premium/import (umum di supermarket)', 'Jul 2026', 'Low', 'Tersedia di supermarket besar dalam kemasan kecil (~Rp15.000-25.000/25gr).');
addRow($sheet, $r, 'Thyme', 'Fresh, hidroponik/import', 'Rp90,000', 'per kg (estimasi)', 'Estimasi tier premium/import', 'Jul 2026', 'Low', 'Dalam kemasan kecil ~Rp20.000/20gr di supermarket. Harga per kg sangat tinggi.');
addRow($sheet, $r, 'Oregano', 'Fresh, hidroponik/import', 'Rp85,000', 'per kg (estimasi)', 'Estimasi tier premium/import', 'Jul 2026', 'Low', 'Kemasan kecil. Untuk masakan skala besar, disarankan beli kering yang lebih ekonomis.');
addRow($sheet, $r, 'Sage', 'Fresh, hidroponik/import', 'Rp100,000', 'per kg (estimasi)', 'Estimasi tier premium/import (jarang tersedia)', 'Jul 2026', 'Low', 'Sangat jarang di pasar Indonesia. Biasanya produk import kemasan kecil.');
addRow($sheet, $r, 'Tarragon', 'Fresh, import premium', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier premium/import niche', 'Jul 2026', 'Low', 'Sangat niche. Hampir tidak tersedia di pasar Indonesia.');
addRow($sheet, $r, 'Marjoram', 'Fresh, import', 'Rp100,000', 'per kg (estimasi)', 'Estimasi tier premium/import niche', 'Jul 2026', 'Low', 'Sangat niche. Disarankan beli versi kering.');
addRow($sheet, $r, 'Chervil', 'Fresh, import premium', 'Rp130,000', 'per kg (estimasi)', 'Estimasi tier premium/import niche', 'Jul 2026', 'Low', 'Sangat jarang. Harga per kg sangat tinggi karena kemasan retail.');
addRow($sheet, $r, 'Burnet', 'Import niche', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier premium/import niche', 'Jul 2026', 'Low', 'Tidak tersedia. Perlu import khusus.');
addRow($sheet, $r, 'Hyssop', 'Import niche', 'Rp130,000', 'per kg (estimasi)', 'Estimasi tier premium/import niche', 'Jul 2026', 'Low', 'Sangat jarang di Indonesia.');
addRow($sheet, $r, 'Lemon Thyme', 'Hidroponik/premium', 'Rp95,000', 'per kg (estimasi)', 'Estimasi tier premium/import niche', 'Jul 2026', 'Low', 'Varitas thyme yang kurang umum.');
addRow($sheet, $r, 'Lemon Verbena', 'Import/herbal premium', 'Rp140,000', 'per kg (estimasi)', 'Estimasi tier premium/import niche', 'Jul 2026', 'Low', 'Sangat niche biasaya untuk teh/herbal.');

addCat($sheet, $r, 'C6.2 - ASIAN HERBS');
addRow($sheet, $r, 'Cilantro (Coriander Leaves)', 'Daun ketumbar, segar lokal', 'Rp20,000', 'per kg (estimasi dari ikat)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Low', 'Umum di pasar tradisional. Dijual per ikat/ons.');
addRow($sheet, $r, 'Vietnamese Coriander', 'Daun laksa/daun kesum', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pasar sayur Asia', 'Jul 2026', 'Low', 'Tersedia di pasar Asia/tradisional tertentu.');
addRow($sheet, $r, 'Dill', 'Fresh, hidroponik/import', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier premium/import', 'Jul 2026', 'Low', 'Kurang umum di Indonesia. Ada di supermarket besar.');
addRow($sheet, $r, 'Mint', 'Daun mint segar lokal', 'Rp25,000', 'per kg (estimasi dari ikat)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Low', 'Cukup umum. Dijual per ikat. Spearmint lebih umum dari peppermint.');
addRow($sheet, $r, 'Spearmint', 'Mint hijau segar lokal', 'Rp25,000', 'per kg (estimasi)', 'Estimasi setara mint biasa', 'Jul 2026', 'Low', 'Sangat umum di pasar tradisional Indonesia.');
addRow($sheet, $r, 'Peppermint', 'Mint segar, hidroponik/premium', 'Rp40,000', 'per kg (estimasi)', 'Estimasi tier premium dari pasar modern', 'Jul 2026', 'Low', 'Peppermint lebih jarang dan sedikit lebih mahal dari spearmint di Indonesia.');
addRow($sheet, $r, 'Curry Leaves', 'Daun kari segar', 'Rp30,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Low', 'Tersedia di pasar tradisional & toko bahan India.');
addRow($sheet, $r, 'Pandan Leaves', 'Daun pandan segar', 'Rp15,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Sangat umum & murah di Indonesia. Dijual per ikat besar.');
addRow($sheet, $r, 'Kaffir Lime Leaves', 'Daun jeruk limau segar', 'Rp20,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Sangat umum di Indonesia. Dijual per ikat.');
addRow($sheet, $r, 'Bay Leaves (Fresh)', 'Daun salam segar', 'Rp12,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Sangat umum & murah di pasar tradisional.');
addRow($sheet, $r, 'Shiso Green', 'Daun shiso hijau (jepang), import', 'Rp100,000', 'per kg (estimasi)', 'Estimasi tier import premium niche', 'Jul 2026', 'Low', 'Shiso (perilla) biasa dijual di supermarket Jepang/marketplace. Harga kemasan 15-20gr ~Rp20.000.');
addRow($sheet, $r, 'Shiso Red', 'Daun shiso merah (umeboshi), import', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier import premium niche', 'Jul 2026', 'Low', 'Lebih jarang dari shiso hijau. Harga lebih mahal.');
addRow($sheet, $r, 'Lemongrass', 'Serai segar lokal', 'Rp12,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Sangat umum & murah. Banyak di pasar tradisional.');
addRow($sheet, $r, 'Lemon Balm', 'Herbal import/niche', 'Rp90,000', 'per kg (estimasi)', 'Estimasi tier premium/import', 'Jul 2026', 'Low', 'Jarang tersedia di Indonesia.');

echo "C5-C6 done. Row: $r\n";

// ==========================================
// C7 - CHILIES & PEPPERS
// ==========================================
addCat($sheet, $r, 'C7 - CHILIES & PEPPERS');
addSub($sheet, $r, 'C7.1 - BELL PEPPER');
addRow($sheet, $r, 'Red Bell Pepper', 'Paprika merah, hidroponik/import', 'Rp45,000', 'per kg', 'Estimasi tier premium/hidroponik (konsisten dengan data C3 sebelumnya)', 'Jul 2026', 'Medium', 'Harga konsisten Rp40.000-55.000 di pasar modern');
addRow($sheet, $r, 'Green Bell Pepper', 'Paprika hijau, hidroponik/import', 'Rp35,000', 'per kg', 'Estimasi tier premium/hidroponik (konsisten dengan data C3 sebelumnya)', 'Jul 2026', 'Medium', 'Biasanya 20-30% lebih murah dari paprika merah');
addRow($sheet, $r, 'Yellow Bell Pepper', 'Paprika kuning, hidroponik/import', 'Rp45,000', 'per kg', 'Estimasi tier premium/hidroponik (konsisten dengan data C3 sebelumnya)', 'Jul 2026', 'Medium', 'Setara harga paprika merah');
addRow($sheet, $r, 'Orange Bell Pepper', 'Paprika oranye, hidroponik/import', 'Rp50,000', 'per kg (estimasi)', 'Estimasi tier premium/hidroponik', 'Jul 2026', 'Low', 'Harga sedikit lebih tinggi dari paprika merah/kuning');
addRow($sheet, $r, 'Purple Bell Pepper', 'Paprika ungu, import premium', 'Rp55,000', 'per kg (estimasi)', 'Estimasi tier import premium niche', 'Jul 2026', 'Low', 'Jarang tersedia. Harga lebih tinggi dari paprika biasa.');
addRow($sheet, $r, 'Thai Chili', 'Cabe Thailand/hijau kecil', 'Rp6,000', 'per ons (Rp60.000/kg estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Low', 'Biasanya dijual per ons di pasar tradisional');
addRow($sheet, $r, 'Fresno', 'Cabai Fresno, import/niche', 'Rp50,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Jarang tersedia di Indonesia. Perlu verifikasi.');
addRow($sheet, $r, 'Serrano', 'Cabai serrano, import', 'Rp55,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Hampir tidak tersedia di pasar lokal. Import.');
addRow($sheet, $r, 'Anaheim', 'Cabai Anaheim, import', 'Rp50,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Digunakan untuk masakan Meksiko. Import.');
addRow($sheet, $r, 'Poblano', 'Cabai Poblano, import', 'Rp60,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Import niche. Jarang tersedia.');
addRow($sheet, $r, 'Pasilla', 'Cabai Pasilla, import', 'Rp70,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Import niche. Sangat jarang');
addRow($sheet, $r, 'Guajillo', 'Cabai Guajillo, import', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Cabai kering Meksiko. Import khusus.');
addRow($sheet, $r, 'Mulato', 'Cabai Mulato, import', 'Rp85,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Sangat jarang. Import.');
addRow($sheet, $r, 'Ancho', 'Cabai Ancho, import', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Poblano kering. Import khusus.');

addSub($sheet, $r, 'C7.2 - FRESH CHILI');
addRow($sheet, $r, 'Red Chili', 'Cabai merah besar, segar', 'Rp35,000', 'per kg (rentang Rp25.000-55.000 musiman)', 'PIHPS/Kompass - harga fluktuatif', 'Jul 2026', 'Medium', 'Harga sangat fluktuatif tergantung musim. Juli 2026 diperkirakan di rentang menengah.');
addRow($sheet, $r, 'Green Chili', 'Cabai hijau besar, segar', 'Rp30,000', 'per kg (estimasi)', 'PIHPS/Kemendag - harga pasar tradisional', 'Jul 2026', 'Medium', 'Biasanya sedikit lebih murah dari cabai merah besar.');
addRow($sheet, $r, 'Bird\'s Eye Chili', 'Cabai rawit merah, segar', 'Rp60,000', 'per kg (rentang Rp45.000-100.000 musiman)', 'Kompas (Rp60.500/kg per 6 Jul 2026) + PIHPS', 'Jul 2026', 'High', 'Harga tercatat Rp60.500/kg (Kompas 6 Jul 2026). Sangat fluktuatif, bisa tembus Rp100.000 saat langka.');
addRow($sheet, $r, 'Cayenne Chili', 'Cabai Cayenne, import/niche', 'Rp55,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Jarang ditemui segar di Indonesia. Bisa diganti dengan cabai keriting lokal yang mirip.');
addRow($sheet, $r, 'Jalapeño', 'Segar, import/hidroponik', 'Rp60,000', 'per kg (estimasi)', 'Estimasi tier import (umum di supermarket besar)', 'Jul 2026', 'Medium', 'Tersedia di supermarket besar dalam kemasan kecil ~Rp15.000-25.000/100gr.');
addRow($sheet, $r, 'Banana Pepper', 'Cabai pisang, import niche', 'Rp50,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Jarang di Indonesia. Perlu verifikasi.');
addRow($sheet, $r, 'Hungarian Wax', 'Cabai Hungarian Wax, import', 'Rp55,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Sangat jarang. Bisa diganti banana pepper atau paprika hijau.');
addRow($sheet, $r, 'Cherry Pepper', 'Cabai cherry, import premium', 'Rp65,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Jarang tersedia.');

addSub($sheet, $r, 'C7.3 - SUPER HOT CHILI');
addRow($sheet, $r, 'Habanero', 'Orange/red, import premium', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Tersedia di supermarket premium dalam jumlah terbatas.');
addRow($sheet, $r, 'Scotch Bonnet', 'Import Caribbean', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Sangat jarang di Indonesia. Bisa diganti habanero.');
addRow($sheet, $r, 'Ghost Pepper', 'Bhut Jolokia, import premium', 'Rp150,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Tersedia terbatas di marketplace. Harga tinggi karena rarity.');
addRow($sheet, $r, 'Carolina Reaper', 'Import, super hot', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import niche (sangat jarang)', 'Jul 2026', 'Low', 'Salah satu cabai terpedas. Hanya untuk menu spesifik.');
addRow($sheet, $r, 'Trinidad Scorpion', 'Import, super hot', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Sangat jarang. Hanya import khusus.');

addSub($sheet, $r, 'C7.4 - DRY CHILI');
addRow($sheet, $r, 'Dried Chili', 'Cabai kering umum (cabe keriting kering)', 'Rp60,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & toko rempah', 'Jul 2026', 'Low', 'Estimasi 2-3x harga cabai segar karena rasio pengeringan.');
addRow($sheet, $r, 'Kashmiri Chili', 'Cabai Kashmir kering import', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Cabai kering India untuk warna merah cerah. Tersedia di toko bahan India.');

echo "C7 done. Row: $r\n";

// ==========================================
// C8 - SEA VEGETABLES
// ==========================================
addCat($sheet, $r, 'C8 - SEA VEGETABLES (Seaweed & Marine Plants)');
addSub($sheet, $r, 'C8.1 - KOMBU FAMILY');
addRow($sheet, $r, 'Kombu', 'Rumput laut kering (kelp), import Jepang', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import Jepang (belum ada data spesifik)', 'Jul 2026', 'Low', 'Tersedia di toko bahan Jepang/marketplace. Untuk dashi & sup.');
addRow($sheet, $r, 'Hidaka Kombu', 'Kombu premium dari Hokkaido', 'Rp350,000', 'per kg (estimasi)', 'Estimasi tier import Jepang premium', 'Jul 2026', 'Low', 'Grade premium, harga lebih tinggi.');
addRow($sheet, $r, 'Rishiri Kombu', 'Kombu premium langka', 'Rp500,000', 'per kg (estimasi)', 'Estimasi tier import Jepang super premium', 'Jul 2026', 'Low', 'Sangat langka. Harga sangat premium.');
addRow($sheet, $r, 'Ma Kombu', 'Kombu grade menengah', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Paling umum digunakan di dapur Jepang.');
addRow($sheet, $r, 'Rausu Kombu', 'Kombu premium khusus', 'Rp450,000', 'per kg (estimasi)', 'Estimasi tier import Jepang super premium', 'Jul 2026', 'Low', 'Sangat langka.');

addSub($sheet, $r, 'C8.2 - WAKAME FAMILY');
addRow($sheet, $r, 'Fresh Wakame', 'Segar (asin/rehidrasi), import', 'Rp100,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Tersedia di toko bahan Jepang dalam kemasan asin.');
addRow($sheet, $r, 'Dried Wakame', 'Kering, import Jepang', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Ringan, 1kg kering setara ~10kg rehidrasi.');
addRow($sheet, $r, 'Salted Wakame', 'Asin/rehidrasi siap pakai', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Cukup umum di supermarket besar & toko bahan Jepang.');

addSub($sheet, $r, 'C8.3 - NORI FAMILY');
addRow($sheet, $r, 'Yaki Nori', 'Nori panggang (lembaran), import Jepang', 'Rp400,000', 'per kg (dari kemasan 10 lembar ~Rp20.000-30.000)', 'Estimasi marketplace & toko bahan Jepang', 'Jul 2026', 'Medium', 'Standar untuk sushi onigiri. Harga per lembar Rp2.000-5.000.');
addRow($sheet, $r, 'Raw Nori', 'Nori mentah (belum dipanggang), import', 'Rp350,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Kurang umum dijual di Indonesia.');
addRow($sheet, $r, 'Seasoned Nori', 'Nori berbumbu (ajitsuke/nori goreng)', 'Rp450,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Harga lebih mahal karena sudah berbumbu.');

addSub($sheet, $r, 'C8.4 - KELP FAMILY');
addRow($sheet, $r, 'Kelp', 'Rumput laut kering umum', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier rumput laut lokal Indonesia', 'Jul 2026', 'Low', 'Indonesia punya budidaya rumput laut yang luas (Eucheuma, Gracilaria). Harga ini untuk kelapa pangan.');
addRow($sheet, $r, 'Giant Kelp', 'Import, besar', 'Rp150,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Tidak umum di Indonesia.');
addRow($sheet, $r, 'Sugar Kelp', 'Import, manis alami', 'Rp180,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Sangat jarang.');

addSub($sheet, $r, 'C8.5 - OTHER SEA VEGETABLES');
addRow($sheet, $r, 'Hijiki', 'Rumput laut hitam, import Jepang', 'Rp300,000', 'per kg (dari kemasan 50-100gr)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Dijual kering dalam kemasan kecil. Harga per kg sangat tinggi.');
addRow($sheet, $r, 'Arame', 'Rumput laut coklat tipis, import', 'Rp280,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Kurang umum.');
addRow($sheet, $r, 'Dulse', 'Rumput laut merah, import premium', 'Rp350,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Sangat jarang di Indonesia.');
addRow($sheet, $r, 'Sea Lettuce', 'Rumput laut hijau, lokal/import', 'Rp100,000', 'per kg (estimasi)', 'Estimasi tier lokal & import', 'Jul 2026', 'Low', 'Beberapa jenis rumput laut hijau dibudidaya di Indonesia.');
addRow($sheet, $r, 'Sea Grapes (Umibudo)', 'Anggur laut, import Jepang premium', 'Rp400,000', 'per kg (estimasi)', 'Estimasi tier import Jepang premium', 'Jul 2026', 'Low', 'Umibudo sangat premium. Harga per kg sangat tinggi. Tersedia terbatas.');
addRow($sheet, $r, 'Irish Moss', 'Karagenan, import', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Bahan baku karagenan. Lebih murah dalam bentuk olahan.');
addRow($sheet, $r, 'Agar Seaweed', 'Agar-agar rumput laut, lokal', 'Rp60,000', 'per kg (estimasi)', 'Estimasi tier lokal Indonesia (budidaya rumput laut)', 'Jul 2026', 'Low', 'Indonesia produsen rumput laut besar. Harga bervariasi.');
addRow($sheet, $r, 'Mozuku', 'Rumput laut Okinawa, import', 'Rp350,000', 'per kg (estimasi)', 'Estimasi tier import Jepang niche', 'Jul 2026', 'Low', 'Sangat jarang. Import khusus.');
addRow($sheet, $r, 'Tosaka Nori', 'Rumput laut merah, import', 'Rp300,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Kurang umum.');
addRow($sheet, $r, 'Mekabu', 'Batang kombu, import', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Sub-produk kombu.');
addRow($sheet, $r, 'Aonori', 'Bubuk rumput laut hijau Jepang', 'Rp500,000', 'per kg (dari kemasan 10-30gr ~Rp10.000-25.000)', 'Estimasi tier import Jepang', 'Jul 2026', 'Low', 'Bubuk nori hijau. Harga per kg sangat tinggi karena kemasan retail kecil.');
addRow($sheet, $r, 'Green Laver', 'Mirip aonori, lokal', 'Rp150,000', 'per kg (estimasi)', 'Estimasi tier lokal/import', 'Jul 2026', 'Low', 'Kurang jelas data pasar.');

echo "C8 done. Row: $r\n";

// ==========================================
// D - FRUITS
// ==========================================
addCat($sheet, $r, 'D - FRUITS');
addSub($sheet, $r, 'D1 - TROPICAL FRUITS');
addRow($sheet, $r, 'Banana', 'Pisang ambon/cavendish, segar', 'Rp18,000', 'per kg (tandan/sisir)', 'Estimasi pengetahuan umum pasar tradisional + PIHPS', 'Jul 2026', 'Medium', 'Export unit value US$0.55/kg (UN Comtrade). Harga pasar Rp15.000-25.000 tergantung kualitas.');
addRow($sheet, $r, 'Mango', 'Mangga manalagi/gedong/golek, musiman', 'Rp25,000', 'per kg (rentang Rp15.000-45.000 musiman)', 'Selina Wamucii (farmgate US$0.92/kg = Rp15.355) + PIHPS', 'Jul 2026', 'Medium', 'Farmgate US$0.92/kg (+24.8% YoY). Harga sangat bergantung musim (panen Nov-Feb dan Sep-Okt).');
addRow($sheet, $r, 'Papaya', 'Pepaya california/bangkok, segar', 'Rp12,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Buah murah & melimpah di Indonesia.');
addRow($sheet, $r, 'Pineapple', 'Nanas madu/subang, segar', 'Rp18,000', 'per buah (~1-2kg)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Dijual per buah. Harga tergantung ukuran & lokasi.');
addRow($sheet, $r, 'Dragon Fruit', 'Buah naga merah/putih, segar', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Semakin populer & banyak dibudidaya. Harga cenderung turun.');
addRow($sheet, $r, 'Jackfruit', 'Nangka muda/matang, segar', 'Rp15,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Nangka muda (untuk sayur) lebih murah dari nangka matang. Harga bervariasi.');
addRow($sheet, $r, 'Durian', 'Musang king/monthong, premium', 'Rp60,000', 'per kg (rentang Rp30.000-150.000 tergantung grade)', 'Estimasi pasar tradisional & online', 'Jul 2026', 'Medium', 'Harga sangat bervariasi tergantung kualitas & musim (panen Des-Feb, Juni-Agustus).');
addRow($sheet, $r, 'Rambutan', 'Musiman, segar', 'Rp10,000', 'per kg (estimasi)', 'Estimasi pasar tradisional musiman', 'Jul 2026', 'Medium', 'Musiman (Nov-Feb). Harga murah saat panen raya.');
addRow($sheet, $r, 'Salak', 'Salak pondoh/pondoh super, segar', 'Rp15,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Cukup murah & stabil.');
addRow($sheet, $r, 'Longan', 'Kelengkeng, segar', 'Rp35,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Harga tergantung musim & asal (lokal vs import Thailand).');
addRow($sheet, $r, 'Lychee', 'Leci, segar/import musiman', 'Rp45,000', 'per kg (estimasi)', 'Estimasi pasar tradisional/import', 'Jul 2026', 'Low', 'Leci kebanyakan import (China/Thailand). Harga tergantung musim global.');
addRow($sheet, $r, 'Guava', 'Jambu biji/bangkok, segar', 'Rp15,000', 'per kg (estimasi)', 'Estimasi pengetahuan umum pasar tradisional', 'Jul 2026', 'Medium', 'Buah umum & murah.');
addRow($sheet, $r, 'Starfruit', 'Belimbing manis, segar', 'Rp20,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Harga cukup stabil.');
addRow($sheet, $r, 'Soursop', 'Sirsak, segar', 'Rp20,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Cukup umum di pasar tradisional.');
addRow($sheet, $r, 'Sapodilla', 'Sawo, segar', 'Rp18,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Harga stabil.');
addRow($sheet, $r, 'Coconut', 'Kelapa tua, segar', 'Rp18,000', 'per butir (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Dijual per butir (bukan per kg). Estimasi 1 butir ~Rp15.000-25.000.');
addRow($sheet, $r, 'Young Coconut', 'Kelapa muda (degan), segar', 'Rp15,000', 'per butir (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Dijual per butir. Harga Rp10.000-20.000 tergantung daerah.');
addRow($sheet, $r, 'Breadfruit', 'Sukun, segar', 'Rp12,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Low', 'Musiman & tidak terlalu umum.');
addRow($sheet, $r, 'Kedondong', 'Segar', 'Rp12,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Low', 'Buah lokal untuk rujak/asinan.');
addRow($sheet, $r, 'Jambu Air', 'Jambu air/citrus, segar', 'Rp18,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Cukup umum.');

addSub($sheet, $r, 'D2 - CITRUS');
addRow($sheet, $r, 'Lemon', 'Impor/ lokal, segar', 'Rp35,000', 'per kg (estimasi)', 'Estimasi pasar modern & tradisional', 'Jul 2026', 'Medium', 'Lemon lokal (California) lebih murah dari import.');
addRow($sheet, $r, 'Lime', 'Jeruk nipis, segar', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Sangat umum. Harga bervariasi musiman.');
addRow($sheet, $r, 'Calamansi', 'Jeruk kalamansi (jeruk sambal), segar', 'Rp30,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Low', 'Sering dipakai untuk sambal & minuman.');
addRow($sheet, $r, 'Orange', 'Jeruk besar/medan, segar', 'Rp22,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Sangat umum di Indonesia.');
addRow($sheet, $r, 'Mandarin', 'Jeruk mandarin import, segar', 'Rp40,000', 'per kg (estimasi)', 'Estimasi pasar modern/import', 'Jul 2026', 'Low', 'Import dari China. Harga tergantung musim.');
addRow($sheet, $r, 'Tangerine', 'Jeruk keprok lokal, segar', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Umum & stabil.');
addRow($sheet, $r, 'Grapefruit', 'Jeruk bali/grapefruit, segar', 'Rp30,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Low', 'Cukup umum di Indonesia. Harga tergantung ukuran.');
addRow($sheet, $r, 'Pomelo', 'Jeruk bali besar, segar', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Umum di Indonesia.');
addRow($sheet, $r, 'Yuzu', 'Import Jepang, premium', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import Jepang premium', 'Jul 2026', 'Low', 'Sangat mahal. Biasanya dipakai perasan kulit, bukan daging buah.');
addRow($sheet, $r, 'Sudachi', 'Import Jepang, premium', 'Rp300,000', 'per kg (estimasi)', 'Estimasi tier import Jepang premium', 'Jul 2026', 'Low', 'Sangat langka di Indonesia.');

addSub($sheet, $r, 'D3 - BERRIES');
addRow($sheet, $r, 'Strawberry', 'Lokal (Lembang, Batu), segar', 'Rp55,000', 'per kg (kotak 250-500gr Rp15.000-30.000)', 'Estimasi pasar modern & tradisional', 'Jul 2026', 'Medium', 'Harga tergantung musim. Lebih murah saat panen raya (Juni-Agustus).');
addRow($sheet, $r, 'Blueberry', 'Import, segar/beku', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Import dari USA/Australia/Chili. Harga sangat tinggi.');
addRow($sheet, $r, 'Raspberry', 'Import, segar/beku', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Sangat mahal karena import & perishable.');
addRow($sheet, $r, 'Blackberry', 'Import, segar/beku', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Sama seperti raspberry.');
addRow($sheet, $r, 'Cranberry', 'Kering/beku, import', 'Rp180,000', 'per kg (estimasi)', 'Estimasi tier import (umum dalam bentuk kering)', 'Jul 2026', 'Low', 'Biasanya dalam bentuk kering (dried cranberry).');
addRow($sheet, $r, 'Mulberry', 'Murbai, segar/lokal', 'Rp35,000', 'per kg (estimasi)', 'Estimasi pasar lokal', 'Jul 2026', 'Low', 'Kurang umum di pasar luas.');
addRow($sheet, $r, 'Gooseberry', 'Import, sangat jarang', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import niche', 'Jul 2026', 'Low', 'Tidak tersedia di Indonesia.');

addSub($sheet, $r, 'D4 - STONE FRUITS');
addRow($sheet, $r, 'Peach', 'Import (Australia/China), segar', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Buah subtropis, harga import premium.');
addRow($sheet, $r, 'Plum', 'Import (Australia/USA), segar', 'Rp75,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Tersedia di supermarket besar. Harga import.');
addRow($sheet, $r, 'Apricot', 'Import, segar/kering', 'Rp90,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Jarang segar. Lebih umum dalam bentuk kering.');
addRow($sheet, $r, 'Nectarine', 'Import, segar', 'Rp90,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Sangat jarang segar di Indonesia.');
addRow($sheet, $r, 'Cherry', 'Import (USA/Australia), segar premium', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Medium', 'Sangat mahal terutama musim Natal/Imlek. Harga bisa Rp200.000-500.000/kg.');

addSub($sheet, $r, 'D5 - MELONS');
addRow($sheet, $r, 'Watermelon', 'Semangka merah/kuning, segar', 'Rp10,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Buah murah & melimpah di musim panas (Juli-Agustus).');
addRow($sheet, $r, 'Cantaloupe', 'Melon oranye, segar', 'Rp18,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Harga cukup stabil.');
addRow($sheet, $r, 'Honeydew', 'Melon hijau, segar', 'Rp20,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Sedikit lebih mahal dari cantaloupe.');
addRow($sheet, $r, 'Korean Melon', 'Melon kuning/Chamoe, import', 'Rp30,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import Korea. Harga lebih tinggi.');

addSub($sheet, $r, 'D6 - APPLES, PEARS & OTHERS');
addRow($sheet, $r, 'Apple', 'Apple lokal (M alang), segar', 'Rp28,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & modern', 'Jul 2026', 'Medium', 'Apel lokal (Malang) lebih murah dari import.');
addRow($sheet, $r, 'Green Apple', 'Granny Smith import, segar', 'Rp45,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Medium', 'Import dari USA/Australia. Harga premium.');
addRow($sheet, $r, 'Red Apple', 'Red delicious/Fuji import, segar', 'Rp40,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Medium', 'Harga import premium.');
addRow($sheet, $r, 'Fuji Apple', 'Apel Fuji import Jepang, segar', 'Rp55,000', 'per kg (estimasi)', 'Estimasi tier import Jepang premium', 'Jul 2026', 'Low', 'Premium & mahal.');
addRow($sheet, $r, 'Pear', 'Pear lokal (Malang), segar', 'Rp30,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Pear lokal lebih murah dari import.');
addRow($sheet, $r, 'Asian Pear', 'Pear import Jepang/Korea (nashi)', 'Rp50,000', 'per kg (estimasi)', 'Estimasi tier import Asia', 'Jul 2026', 'Low', 'Import premium.');
addRow($sheet, $r, 'Persimmon', 'Kesemek, segar musiman', 'Rp35,000', 'per kg (estimasi)', 'Estimasi pasar tradisional musiman', 'Jul 2026', 'Low', 'Musiman, tidak selalu tersedia.');
addRow($sheet, $r, 'Kiwi', 'Import (NZ/China), segar', 'Rp45,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Medium', 'Tersedia di supermarket. Harga stabil.');
addRow($sheet, $r, 'Fig', 'Import, segar/kering', 'Rp100,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Fig segar sangat jarang. Lebih umum dalam bentuk kering atau kalengan.');
addRow($sheet, $r, 'Pomegranate', 'Delima import, segar', 'Rp70,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Medium', 'Tersedia di supermarket besar. Harga tinggi.');
addRow($sheet, $r, 'Avocado', 'Alpukat mentega/fuerte, segar', 'Rp30,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & modern', 'Jul 2026', 'Medium', 'Harga bervariasi tergantung jenis & musim.');

echo "D done. Row: $r\n";

// ==========================================
// E - DAIRY
// ==========================================
addCat($sheet, $r, 'E. DAIRY');
addSub($sheet, $r, 'E1 - MILK');
addRow($sheet, $r, 'Fresh Milk', 'Susu sapi segar (peternak lokal)', 'Rp18,000', 'per liter (estimasi)', 'Estimasi harga susu segar dari peternak', 'Jul 2026', 'Medium', 'Harga susu segar dari peternak bervariasi tergantung daerah. Koperasi susu biasanya Rp15.000-20.000/L.');
addRow($sheet, $r, 'UHT Milk', 'Susu UHT full cream (Ultra Milk/Diamond)', 'Rp24,000', 'per liter', 'Estimasi harga eceran Indomaret/Alfamart', 'Jul 2026', 'Medium', 'Harga eceran modern retail. Grosir bisa lebih murah ~Rp22.000/L.');
addRow($sheet, $r, 'Skim Milk', 'Susu UHT low fat/skim (Diamond/Ultra)', 'Rp25,000', 'per liter', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Sedikit lebih mahal dari full cream.');
addRow($sheet, $r, 'Full Cream Milk', 'Susu bubuk full cream (Anchor/Lactona)', 'Rp90,000', 'per kg (kaleng 1-2kg)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Anchor 1kg ~Rp90.000. Harga bervariasi tergantung brand.');
addRow($sheet, $r, 'Evaporated Milk', 'Susu evaporasi (Carnation/F&N)', 'Rp28,000', 'per kaleng 385gr (~Rp73.000/kg)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Biasanya dibeli per kaleng 385gr. Grosir case lebih murah.');
addRow($sheet, $r, 'Condensed Milk', 'Susu kental manis (Frisian Flag/Indomilk)', 'Rp18,000', 'per kaleng 370gr (~Rp49.000/kg)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Harga per kaleng. Untuk industri, tersedia kemasan pouch/kaleng besar.');

addSub($sheet, $r, 'E2 - CREAM');
addRow($sheet, $r, 'Heavy Cream', 'Krim kental (Anchor/Nestle), UHT', 'Rp60,000', 'per liter (estimasi)', 'Estimasi harga eceran supermarket', 'Jul 2026', 'Medium', 'Nestle Pure Cream 1L ~Rp55.000-70.000. Untuk F&B, import Anchor/Paul.');
addRow($sheet, $r, 'Whipping Cream', 'Krim kocok (Anchor/Emborg), UHT', 'Rp65,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Anchor UHT 1L ~Rp65.000-80.000. Untuk kebutuhan pastry & dessert.');
addRow($sheet, $r, 'Cooking Cream', 'Krim masak (Nestle/Prochiz)', 'Rp50,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Lebih ringan dari heavy cream. Untuk masakan creamy.');
addRow($sheet, $r, 'Double Cream', 'Krim double, import', 'Rp90,000', 'per liter (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Jarang tersedia di Indonesia. Import.');
addRow($sheet, $r, 'Single Cream', 'Krim single, import', 'Rp75,000', 'per liter (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Sangat jarang.');

addSub($sheet, $r, 'E3 - BUTTER & MARGARINE');
addRow($sheet, $r, 'Unsalted Butter', 'Anchor/Devondale/Wijsman, import', 'Rp75,000', 'per kg (block 200-250gr ~Rp15.000-20.000)', 'Estimasi harga eceran F&B', 'Jul 2026', 'Medium', 'Anchor 227gr ~Rp17.000-22.000. Harga tergantung brand dan volume.');
addRow($sheet, $r, 'Salted Butter', 'Anchor/Devondale, import', 'Rp70,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Sedikit lebih murah dari unsalted butter.');
addRow($sheet, $r, 'Clarified Butter', 'Butter murni/minyak samin', 'Rp100,000', 'per kg (estimasi)', 'Estimasi dari harga ghee', 'Jul 2026', 'Low', 'Proses pembuatan menaikkan harga. Tersedia terbatas.');
addRow($sheet, $r, 'Ghee', 'Minyak samin/sapi, lokal/import', 'Rp90,000', 'per kg (kemasan 500gr-1kg)', 'Estimasi pasar tradisional & modern', 'Jul 2026', 'Medium', 'Ghee lokal (Samin) lebih murah dari import. Banyak digunakan di masakan Melayu & India.');
addRow($sheet, $r, 'Margarine', 'Margarin kemasan (Blue Band/Simas)', 'Rp25,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Margarin jauh lebih murah dari butter. Untuk baking & masak sehari-hari.');

addSub($sheet, $r, 'E4 - CHEESE');
addRow($sheet, $r, 'Mozzarella', 'Bentuk block/shredded, lokal/import', 'Rp120,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Mozzarella lokal (Prochiz/Greenfields) sekitar Rp100.000-150.000/kg. Import lebih mahal.');
addRow($sheet, $r, 'Cheddar', 'Cheddar kuning/putih, lokal/import', 'Rp100,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Cheddar lokal (Prochiz/Kraft) Rp80.000-120.000/kg. Import premium (Vintage) lebih mahal.');
addRow($sheet, $r, 'Parmesan', 'Parmesan block/grated, import', 'Rp180,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Medium', 'Parmesan import (Kraft/Zanetti) Rp150.000-250.000/kg. Grated cheese lebih murah.');
addRow($sheet, $r, 'Gouda', 'Import premium', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Gouda import (Belanda). Harga premium.');
addRow($sheet, $r, 'Swiss', 'Emmental/cheese import', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import premium.');
addRow($sheet, $r, 'Brie', 'Soft cheese import premium', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Import Prancis. Harga premium.');
addRow($sheet, $r, 'Camembert', 'Soft cheese import premium', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Import Prancis. Setara Brie.');
addRow($sheet, $r, 'Cream Cheese', 'Philadelphia/Prochiz, spread', 'Rp110,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Philadelphia 180gr ~Rp25.000-30.000. Untuk cheesecake & spread.');
addRow($sheet, $r, 'Ricotta', 'Import/cheese segar', 'Rp100,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Jarang tersedia di Indonesia.');
addRow($sheet, $r, 'Feta', 'Import Yunani, brine cheese', 'Rp180,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import. Harga premium.');
addRow($sheet, $r, 'Blue Cheese', 'Roquefort/Gorgonzola, import premium', 'Rp300,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Import. Harga sangat tinggi.');
addRow($sheet, $r, 'Provolone', 'Import Italia, semi-hard', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Sangat jarang di Indonesia.');

addSub($sheet, $r, 'E5 - FERMENTED DAIRY');
addRow($sheet, $r, 'Yogurt', 'Yogurt plain (Cimory/Biokul), kemasan', 'Rp45,000', 'per kg (dari kemasan 1L ~Rp45.000)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Untuk produksi volume besar, bisa membuat yogurt sendiri dari susu segar.');
addRow($sheet, $r, 'Greek Yogurt', 'Yogurt Yunani (Biokul/Greek Gods)', 'Rp70,000', 'per kg (estimasi)', 'Estimasi tier premium', 'Jul 2026', 'Low', 'Lebih mahal dari yogurt biasa karena protein lebih tinggi.');
addRow($sheet, $r, 'Sour Cream', 'Krim asam import/lokal', 'Rp90,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Alternatif: bisa membuat sendiri dari cream & lemon juice.');
addRow($sheet, $r, 'Buttermilk', 'Susu fermentasi/buttermilk', 'Rp35,000', 'per liter (estimasi)', 'Estimasi tier import/langka', 'Jul 2026', 'Low', 'Alternatif: susu + lemon juice atau yogurt encer.');
addRow($sheet, $r, 'Kefir', 'Susu fermentasi probiotik', 'Rp50,000', 'per liter (estimasi)', 'Estimasi tier speciality', 'Jul 2026', 'Low', 'Mulai populer di Indonesia. Tersedia di supermarket besar.');

echo "E done. Row: $r\n";

// ==========================================
// F - SAUCES & CONDIMENTS
// ==========================================
addCat($sheet, $r, 'F. SAUCES & CONDIMENTS');
addSub($sheet, $r, 'F1 - MOTHER SAUCES');
addRow($sheet, $r, 'Béchamel', 'Saus putih/krim susu (homemade estimate)', 'Rp60,000', 'per kg (estimasi bahan baku)', 'Estimasi biaya produksi dari butter, susu, tepung', 'Jul 2026', 'Low', 'Homemade cost. Tergantung harga butter & susu yang dipakai.');
addRow($sheet, $r, 'Velouté', 'Saus kaldu putih (homemade)', 'Rp50,000', 'per kg (estimasi bahan baku)', 'Estimasi biaya produksi', 'Jul 2026', 'Low', 'Berbasis kaldu ayam/ikan + roux.');
addRow($sheet, $r, 'Espagnole', 'Saus coklat/roasted (homemade)', 'Rp55,000', 'per kg (estimasi)', 'Estimasi biaya produksi', 'Jul 2026', 'Low', 'Berbasis kaldu sapi + mirepoix + tomato paste.');
addRow($sheet, $r, 'Tomato Sauce', 'Saus tomat kemasan (Heinz/ABC)', 'Rp25,000', 'per kg', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Heinz/ABC Rp20.000-30.000/kg. Untuk volume besar, bisa beli drum/kaleng besar.');
addRow($sheet, $r, 'Hollandaise', 'Saus kuning telur+butter (homemade)', 'Rp100,000', 'per kg (estimasi)', 'Estimasi biaya produksi (butter mahal)', 'Jul 2026', 'Low', 'Homemade cost tinggi karena butter. Mix powder juga tersedia.');

addSub($sheet, $r, 'F2 - ASIAN SAUCES');
addRow($sheet, $r, 'Soy Sauce', 'Kecap asin (Kikkoman/ABC)', 'Rp30,000', 'per liter/botol 600ml', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Kikkoman 600ml ~Rp35.000. ABC Kecap Asin ~Rp25.000. Grosir lebih murah.');
addRow($sheet, $r, 'Light Soy', 'Kecap asin encer (China/Singapore)', 'Rp25,000', 'per botol 600ml', 'Estimasi harga eceran Asian store', 'Jul 2026', 'Low', 'Kecap asin China ratio garam lebih tinggi dari Jepang.');
addRow($sheet, $r, 'Dark Soy', 'Kecap asin tua/kental', 'Rp25,000', 'per botol 600ml', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Untuk warna & rasa manis gurih.');
addRow($sheet, $r, 'Tamari', 'Kecap asin Jepang gluten-free', 'Rp60,000', 'per botol 500ml', 'Estimasi harga eceran supermarket', 'Jul 2026', 'Low', 'Lebih mahal dari kecap asin biasa.');
addRow($sheet, $r, 'Teriyaki', 'Saus teriyaki (Kikkoman)', 'Rp60,000', 'per botol 500ml (~Rp120.000/L)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Kikkoman Teriyaki 500ml ~Rp60.000. Alternatif: buat sendiri dari kecap asin + mirin + gula.');
addRow($sheet, $r, 'Ponzu', 'Saus citrus Jepang (Kikkoman/Mizkan)', 'Rp75,000', 'per botol 500ml', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Harga cukup mahal. Bisa buat sendiri dari dashi + citrus.');
addRow($sheet, $r, 'Oyster Sauce', 'Saus tiram (Lee Kum Kee/Saori)', 'Rp35,000', 'per botol 500g', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Lee Kum Kee 510g ~Rp35.000. Saori lebih murah ~Rp25.000.');
addRow($sheet, $r, 'Fish Sauce', 'Kecap ikan (Red Boat/Viet Phu)', 'Rp40,000', 'per botol 500ml', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Red Boat 500ml ~Rp65.000 (premium). Viet Phu/Khong Guan ~Rp25.000-40.000.');
addRow($sheet, $r, 'Hoisin', 'Saus hoisin (Lee Kum Kee)', 'Rp40,000,', 'per botol 500g', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Umum di toko bahan Asia. Harga sedang.');
addRow($sheet, $r, 'Kecap Manis', 'Kecap manis (ABC/Bango)', 'Rp22,000', 'per botol 600ml', 'Estimasi harga eceran', 'Jul 2026', 'High', 'Bahan baku sangat umum di Indonesia. ABC 600ml ~Rp20.000. Bango premium ~Rp25.000.');
addRow($sheet, $r, 'Kecap Asin', 'Kecap asin (ABC)', 'Rp15,000', 'per botol 600ml', 'Estimasi harga eceran', 'Jul 2026', 'High', 'Sangat umum & murah.');
addRow($sheet, $r, 'Miso', 'Pasta miso (Marukome/Hikari)', 'Rp80,000', 'per kg (kemasan 500g ~Rp40.000)', 'Estimasi harga eceran supermarket', 'Jul 2026', 'Medium', 'Miso putih/shio miso paling umum. Miso merah sedikit lebih mahal.');
addRow($sheet, $r, 'Gochujang', 'Pasta cabai Korea (CJ/Ottogi)', 'Rp70,000,', 'per kg (kemasan 500g-1kg)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'CJ Haechandle 1kg ~Rp65.000-80.000 di marketplace.');
addRow($sheet, $r, 'Ssamjang', 'Saus ssam Korea (CJ)', 'Rp65,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Campuran gochujang + doenjang. Harga setara gochujang.');

addSub($sheet, $r, 'F3 - WESTERN SAUCES');
addRow($sheet, $r, 'Demi Glace', 'Saus coklat pekat (homemade/instant)', 'Rp150,000', 'per kg (estimasi homemade)', 'Estimasi biaya produksi homemade', 'Jul 2026', 'Low', 'Homemade cost sangat tinggi (tulang sapi roasted, wine). Mix powder lebih murah.');
addRow($sheet, $r, 'Brown Sauce', 'Saus coklat Inggris (HP Sauce)', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'HP Sauce import. Harga premium.');
addRow($sheet, $r, 'Mushroom Sauce', 'Saus jamur (homemade)', 'Rp70,000', 'per kg (estimasi)', 'Estimasi biaya produksi', 'Jul 2026', 'Low', 'Tergantung harga jamur yang dipakai.');
addRow($sheet, $r, 'Black Pepper Sauce', 'Saus lada hitam (homemade/instant)', 'Rp40,000', 'per kg (estimasi)', 'Estimasi biaya produksi/harga sachet', 'Jul 2026', 'Low', 'Saus instan sachet juga tersedia murah.');
addRow($sheet, $r, 'BBQ Sauce', 'Saus BBQ (Heinz/Clancy)', 'Rp35,000', 'per botol 500g', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Clancy/Alfagift ~Rp25.000. Heinz premium ~Rp45.000.');
addRow($sheet, $r, 'Gravy', 'Saus daging (homemade/instant)', 'Rp40,000', 'per kg (estimasi)', 'Estimasi biaya produksi/instant mix', 'Jul 2026', 'Low', 'Instant gravy powder lebih ekonomis.');
addRow($sheet, $r, 'Garlic Butter Sauce', 'Saus butter bawang putih', 'Rp60,000', 'per kg (estimasi)', 'Estimasi biaya produksi', 'Jul 2026', 'Low', 'Tergantung harga butter yang dipakai.');
addRow($sheet, $r, 'Alfredo', 'Saus krim Italia (homemade)', 'Rp70,000', 'per kg (estimasi)', 'Estimasi biaya produksi (cream + parmesan)', 'Jul 2026', 'Low', 'Homemade cost tinggi karena cream & parmesan.');
addRow($sheet, $r, 'Carbonara Base', 'Base saus carbonara', 'Rp60,000,', 'per kg (estimasi)', 'Estimasi biaya produksi', 'Jul 2026', 'Low', 'Mix egg + cream + cheese + bacon cost.');
addRow($sheet, $r, 'Marinara', 'Saus tomat Italia', 'Rp30,000', 'per kg (estimasi)', 'Estimasi biaya produksi (tomat + herbs)', 'Jul 2026', 'Low', 'Relatif murah berbasis tomat.');
addRow($sheet, $r, 'Pesto', 'Saus basil Italia', 'Rp150,000', 'per kg (estimasi)', 'Estimasi biaya produksi (basil mahal)', 'Jul 2026', 'Low', 'Basil, pine nuts, parmesan. Homemade cost tinggi.');

addSub($sheet, $r, 'F4 - CONDIMENTS');
addRow($sheet, $r, 'Mayonnaise', 'Mayones (Maestro/ABC/Kewpie)', 'Rp40,000,', 'per kg (botol 500ml-1L)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Maestro 1kg ~Rp35.000-45.000. Kewpie Jepang lebih mahal.');
addRow($sheet, $r, 'Mustard', 'Mustard kuning (Heinz/Maestro)', 'Rp25,000', 'per botol 300g (~Rp85.000/kg)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Yang umum di Indonesia mustard kuning botol.');
addRow($sheet, $r, 'Dijon', 'Mustard Dijon (Maille/Grey Poupon)', 'Rp90,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Import premium. Jauh lebih mahal dari mustard biasa.');
addRow($sheet, $r, 'Whole Grain Mustard', 'Mustard biji utuh, import', 'Rp100,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import.Premium.');
addRow($sheet, $r, 'Ketchup', 'Saus tomat (Heinz/ABC)', 'Rp35,000', 'per botol 500g', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Heinz 320g ~Rp25.000. ABC ~Rp15.000. Grosir lebih murah.');
addRow($sheet, $r, 'Chili Sauce', 'Saus cabai (ABC/Sambal Indofood)', 'Rp20,000', 'per botol 500g', 'Estimasi harga eceran', 'Jul 2026', 'High', 'Sangat umum & murah.');
addRow($sheet, $r, 'Sambal', 'Sambal terasi/bawang (homemade/instant)', 'Rp35,000', 'per kg', 'Estimasi biaya produksi/harga eceran', 'Jul 2026', 'Medium', 'Homemade dengan cabai segar. Sambal instant botol (ABC/Indofood) ~Rp25.000.');
addRow($sheet, $r, 'Hot Sauce', 'Saus pedas (Tabasco/Sriracha)', 'Rp100,000', 'per liter (Tabasco 150ml ~Rp55.000)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Tabasco 150ml ~Rp55.000. Sriracha 500ml ~Rp70.000. Harga premium.');
addRow($sheet, $r, 'Worcestershire', 'Saus inggris (Lea & Perrins)', 'Rp55,000,', 'per botol 300ml (~Rp185.000/L)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Lea & Perrins 300ml ~Rp55.000. ABC Saus Inggris lebih murah.');
addRow($sheet, $r, 'Tabasco', 'Tabasco original/berbagai varian', 'Rp350,000', 'per liter (dari botol 150ml Rp55.000)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Dihitung per liter dari botol retail 150ml. Grosir lebih murah.');

addSub($sheet, $r, 'F5 - DRESSINGS');
addRow($sheet, $r, 'Caesar', 'Caesar dressing (homemade/instant)', 'Rp80,000', 'per kg (estimasi)', 'Estimasi biaya produksi/harga eceran', 'Jul 2026', 'Low', 'Berbasis minyak, anchovy, parmesan.');
addRow($sheet, $r, 'Italian', 'Italian dressing (homemade/instant)', 'Rp60,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Berbasis minyak zaitun + vinegar + herbs.');
addRow($sheet, $r, 'Ranch', 'Ranch dressing (instant mix)', 'Rp70,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Instant mix powder atau homemade.');
addRow($sheet, $r, 'Thousand Island', 'Saus thousand island (homemade/instant)', 'Rp45,000', 'per kg (estimasi)', 'Estimasi biaya produksi (mayo + ketchup)', 'Jul 2026', 'Low', 'Mudah dibuat dari mayones + ketchup + acar.');
addRow($sheet, $r, 'French Dressing', 'French dressing', 'Rp50,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Berbasis minyak + vinegar + paprika.');
addRow($sheet, $r, 'Sesame Dressing', 'Dressing wijen (Jepang)', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Populer untuk salad ala Jepang. Tersedia di supermarket.');
addRow($sheet, $r, 'Vinaigrette', 'Vinaigrette dasar', 'Rp70,000', 'per kg (estimasi)', 'Estimasi biaya produksi', 'Jul 2026', 'Low', 'Berbasis minyak + vinegar. Tergantung minyak yang dipakai.');
addRow($sheet, $r, 'Balsamic Dressing', 'Dressing balsamic', 'Rp90,000', 'per kg (estimasi)', 'Estimasi biaya produksi', 'Jul 2026', 'Low', 'Balsamic vinegar mahal, menaikkan biaya.');

echo "F done. Row: $r\n";

// ==========================================
// G - HERBS, SPICES & SEASONINGS
// ==========================================
addCat($sheet, $r, 'G. HERBS, SPICES & SEASONINGS');
addSub($sheet, $r, 'G1 - FRESH HERBS');
// Note: already covered in C6. This section for completeness
addRow($sheet, $r, 'Parsley', 'Daun peterseli segar', 'Rp45,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di kategori C6 Fresh Herbs.');
addRow($sheet, $r, 'Basil', 'Kemangi segar', 'Rp20,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.1.');
addRow($sheet, $r, 'Thai Basil', 'Kemangi Thailand', 'Rp25,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.1.');
addRow($sheet, $r, 'Mint', 'Daun mint segar', 'Rp25,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.2.');
addRow($sheet, $r, 'Rosemary', 'Fresh rosemary', 'Rp80,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.1.');
addRow($sheet, $r, 'Thyme', 'Fresh thyme', 'Rp90,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.1.');
addRow($sheet, $r, 'Oregano', 'Fresh oregano', 'Rp85,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.1.');
addRow($sheet, $r, 'Sage', 'Fresh sage', 'Rp100,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.1.');
addRow($sheet, $r, 'Dill', 'Fresh dill', 'Rp80,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.2.');
addRow($sheet, $r, 'Tarragon', 'Fresh tarragon', 'Rp120,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.1.');
addRow($sheet, $r, 'Cilantro', 'Daun ketumbar segar', 'Rp20,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.2.');
addRow($sheet, $r, 'Curry Leaves', 'Daun kari segar', 'Rp30,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.2.');
addRow($sheet, $r, 'Pandan', 'Daun pandan segar', 'Rp15,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.2.');
addRow($sheet, $r, 'Kaffir Lime Leaves', 'Daun jeruk segar', 'Rp20,000', 'per kg (estimasi)', 'Konsisten dengan entri C6', 'Jul 2026', 'Low', 'Sudah ada di C6.2.');

addSub($sheet, $r, 'G2 - DRIED HERBS');
addRow($sheet, $r, 'Dried Basil', 'Kemangi kering', 'Rp80,000', 'per kg (estimasi)', 'Estimasi dari harga fresh + rasio kering', 'Jul 2026', 'Low', 'Rasio basah ke kering ~10:1. Harga lebih mahal per kg.');
addRow($sheet, $r, 'Dried Oregano', 'Oregano kering', 'Rp60,000', 'per kg (estimasi)', 'Estimasi harga eceran toko bumbu', 'Jul 2026', 'Low', 'Cukup umum. Harga bervariasi.');
addRow($sheet, $r, 'Dried Thyme', 'Thyme kering', 'Rp70,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Umum di supermarket.');
addRow($sheet, $r, 'Dried Rosemary', 'Rosemary kering', 'Rp80,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Tersedia di supermarket.');
addRow($sheet, $r, 'Mixed Herbs', 'Campuran herbs kering (Italia)', 'Rp65,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Campuran oregano, basil, thyme, rosemary.');

addSub($sheet, $r, 'G3 - WHOLE SPICES');
addRow($sheet, $r, 'Black Pepper', 'Lada hitam butir, lokal', 'Rp85,000', 'per kg (farmgate US$5.06/kg = Rp84.292)', 'Selina Wamucii (FAOSTAT farmgate US$5.06/kg + pasar tradisional)', 'Jul 2026', 'High', 'Indonesia #1 exporter lada hitam global. Harga pasar Rp80.000-100.000. Farmgate Rp84.292/kg.');
addRow($sheet, $r, 'White Pepper', 'Lada putih butir, lokal', 'Rp90,000', 'per kg (estimasi)', 'Estimasi dari tier harga lada hitam + proses pengelupasan', 'Jul 2026', 'Medium', 'Lada putih lebih mahal dari hitam karena proses produksi lebih rumit.');
addRow($sheet, $r, 'Coriander Seed', 'Ketumbar butir, lokal', 'Rp20,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Murah & melimpah di Indonesia.');
addRow($sheet, $r, 'Cumin', 'Jinten putih, import', 'Rp40,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & toko rempah', 'Jul 2026', 'Medium', 'Cukup umum. Harga stabil.');
addRow($sheet, $r, 'Fennel', 'Adas/fennel seed, lokal', 'Rp18,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Umum di Indonesia.');
addRow($sheet, $r, 'Star Anise', 'Pekak/bunga lawang, import China', 'Rp60,000', 'per kg (estimasi)', 'Estimasi toko rempah & pasar tradisional', 'Jul 2026', 'Medium', 'Import dari China. Harga fluktuatif.');
addRow($sheet, $r, 'Cinnamon', 'Kayu manis batang (Korintje)', 'Rp75,000', 'per kg (farmgate US$4.52/kg)', 'Selina Wamucii (FAOSTAT farmgate) + pasar tradisional', 'Jul 2026', 'Medium', 'Indonesia penghasil kayu manis. Harga pasar Rp70.000-90.000/kg.');
addRow($sheet, $r, 'Clove', 'Cengkeh, lokal', 'Rp90,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & petani', 'Jul 2026', 'Medium', 'Indonesia produsen cengkeh besar. Harga fluktuatif.');
addRow($sheet, $r, 'Cardamom', 'Kapulaga putih/hijau, import/lokal', 'Rp180,000', 'per kg (farmgate US$9.84-12.30/kg = Rp163.883-204.854)', 'Selina Wamucii (FAOSTAT) + pasar tradisional', 'Jul 2026', 'Medium', 'Kapulaga India (hijau) lebih mahal dari kapulaga Jawa (putih).');
addRow($sheet, $r, 'Nutmeg', 'Pala butiran, lokal (Manado)', 'Rp60,000', 'per kg (farmgate US$3.57/kg = Rp59.433)', 'Selina Wamucii (FAOSTAT) + pasar tradisional', 'Jul 2026', 'Medium', 'Indonesia produsen pala besar. Pala Manado terkenal berkualitas.');
addRow($sheet, $r, 'Bay Leaf', 'Daun salam kering, lokal', 'Rp15,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Sangat murah & melimpah.');
addRow($sheet, $r, 'Szechuan Pepper', 'Lada Sichuan, import', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import China. Cukup tersedia di toko bahan Asia.');

addSub($sheet, $r, 'G4 - GROUND SPICES');
addRow($sheet, $r, 'Turmeric Powder', 'Kunyit bubuk, lokal', 'Rp40,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & modern', 'Jul 2026', 'Medium', 'Bubuk kunyit lokal murah. Untuk kualitas premium (Kunyit Jahe) lebih mahal.');
addRow($sheet, $r, 'Paprika', 'Paprika bubuk, import/hungaria', 'Rp70,000', 'per kg (estimasi)', 'Estimasi toko bumbu & supermarket', 'Jul 2026', 'Low', 'Paprika bubuk sebagian besar import. Harga bervariasi.');
addRow($sheet, $r, 'Chili Powder', 'Cabai bubuk, lokal', 'Rp50,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Cabe kering yang dihaluskan. Cukup murah.');
addRow($sheet, $r, 'Curry Powder', 'Kari bubuk campuran, lokal/import', 'Rp40,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & modern', 'Jul 2026', 'Medium', 'Campuran rempah. Harga bervariasi tergantung komposisi.');
addRow($sheet, $r, 'Garam Masala', 'Campuran rempah India, import', 'Rp80,000', 'per kg (estimasi)', 'Estimasi toko bahan India & supermarket', 'Jul 2026', 'Low', 'Import India. Harga premium.');
addRow($sheet, $r, 'Cinnamon Powder', 'Kayu manis bubuk, lokal', 'Rp80,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Bubuk dari kayu manis Korintje.');
addRow($sheet, $r, 'Garlic Powder', 'Bawang putih bubuk, import/lokal', 'Rp55,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & modern', 'Jul 2026', 'Low', 'Import China dominan. Lokal juga tersedia.');
addRow($sheet, $r, 'Onion Powder', 'Bawang bombay bubuk, import', 'Rp60,000', 'per kg (estimasi)', 'Estimasi toko bumbu', 'Jul 2026', 'Low', 'Umumnya import.');
addRow($sheet, $r, 'Ginger Powder', 'Jahe bubuk, lokal', 'Rp60,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & modern', 'Jul 2026', 'Medium', 'Lokal banyak tersedia.');

addSub($sheet, $r, 'G5 - SALT, SUGAR & SEASONINGS');
addRow($sheet, $r, 'Salt', 'Garam dapur halus (Refina)', 'Rp5,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'High', 'Sangat murah & stabil. Harga Rp4.000-6.000/kg.');
addRow($sheet, $r, 'Sea Salt', 'Garam laut kasar, lokal', 'Rp12,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Sedikit lebih mahal dari garam halus.');
addRow($sheet, $r, 'Kosher Salt', 'Garam kasar (Diamond/import)', 'Rp30,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Import. Harga lebih tinggi.');
addRow($sheet, $r, 'Himalayan Salt', 'Garam himalaya, import', 'Rp30,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Cukup populer. Harga bervariasi.');
addRow($sheet, $r, 'White Sugar', 'Gula pasir putih (Gulaku)', 'Rp18,000', 'per kg (estimasi)', 'PIHPS/Kemendag - harga acuan', 'Jul 2026', 'Medium', 'Harga acuan Rp17.000-20.000. Fluktuatif tergantung stok nasional.');
addRow($sheet, $r, 'Brown Sugar', 'Gula aren/gula merah cetak', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Gula aren lokal. Harga bervariasi tergantung kemurnian.');
addRow($sheet, $r, 'Palm Sugar', 'Gula palem (gula kelapa)', 'Rp30,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & modern', 'Jul 2026', 'Medium', 'Gula kelapa organik lebih mahal. Gula palem cetakan lebih murah.');
addRow($sheet, $r, 'Icing Sugar', 'Gula halus/donat (Gulaku)', 'Rp22,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Gula pasir yang dihaluskan. Tepung maizena campuran.');
addRow($sheet, $r, 'MSG', 'Micin (Sasa/Ajinomoto)', 'Rp18,000', 'per kg', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Sasa/MSG biasa Rp15.000-20.000/kg. Harga sangat stabil.');
addRow($sheet, $r, 'Chicken Powder', 'Kaldu ayam bubuk (Masako/Royco)', 'Rp35,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Masako 1kg ~Rp35.000. Royco ~Rp35.000-45.000.');
addRow($sheet, $r, 'Mushroom Seasoning', 'Kaldu jamur (Totole/LadyFarm)', 'Rp55,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Totole kaldu jamur 500gr ~Rp30.000. Sedikit lebih mahal dari kaldu ayam.');
addRow($sheet, $r, 'Dashi Powder', 'Kaldu Jepang (Ajinomoto/Hondashi)', 'Rp120,000', 'per kg (dari kemasan 100gr ~Rp12.000)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Hondashi 100gr ~Rp12.000-15.000. Ajinomoto Dashi ~Rp70.000/500gr.');
addRow($sheet, $r, 'Vanilla Extract', 'Ekstrak vanili (Tulip/Murni)', 'Rp500,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Vanilla extract murni sangat mahal. Vanili sintesis/imitation lebih murah. Vanili asli bisa Rp500.000-1.500.000/L.');

echo "G done. Row: $r\n";

// ==========================================
// H - BAKING & DRY GOODS
// ==========================================
addCat($sheet, $r, 'H. BAKING & DRY GOODS');
addSub($sheet, $r, 'H1 - FLOUR');
addRow($sheet, $r, 'All Purpose Flour', 'Tepung terigu protein sedang (Segitiga Biru)', 'Rp13,000', 'per kg (kemasan 1kg)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Harga stabil. Segitiga Biru ~Rp13.000/kg. Bogasari premix lebih mahal.');
addRow($sheet, $r, 'Bread Flour', 'Tepung terigu protein tinggi (Cakra Kembar)', 'Rp14,000', 'per kg (kemasan 1kg)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Cakra Kembar ~Rp14.000/kg. Untuk roti & bakery.');
addRow($sheet, $r, 'Cake Flour', 'Tepung terigu protein rendah (Kunci Biru)', 'Rp13,000', 'per kg (kemasan 1kg)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Kunci Biru ~Rp13.000/kg. Untuk cake & pastry.');
addRow($sheet, $r, 'Rice Flour', 'Tepung beras (Rose Brand)', 'Rp16,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Rose Brand tepung beras ~Rp16.000/kg. Cukup stabil.');
addRow($sheet, $r, 'Glutinous Rice Flour', 'Tepung ketan (Rose Brand)', 'Rp18,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Rose Brand tepung ketan ~Rp18.000/kg.');
addRow($sheet, $r, 'Corn Flour (Maizena)', 'Tepung jagung/maizena (Maizenaku)', 'Rp15,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Maizenaku ~Rp15.000/kg. Untuk pengental.');
addRow($sheet, $r, 'Tapioca Flour', 'Tepung kanji/tapioka (Rose Brand)', 'Rp14,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Tapioka cap Pak Tani/terbang ~Rp12.000-16.000/kg.');
addRow($sheet, $r, 'Potato Starch', 'Tepung kentang, import', 'Rp50,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Tidak umum di Indonesia. Untuk resep Jepang/Korea.');
addRow($sheet, $r, 'Cornstarch', 'Tepung maizena, lokal', 'Rp15,000', 'per kg (estimasi)', 'Estimasi harga eceran (setara Corn Flour)', 'Jul 2026', 'Medium', 'Sama dengan jagung/maizena di Indonesia.');

addSub($sheet, $r, 'H2 - BAKING INGREDIENTS');
addRow($sheet, $r, 'Baking Powder', 'Koepoe-Koepoe/Hartono', 'Rp20,000', 'per kg (dari kemasan 11g-50g)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Koepoe-Koepoe ~Rp5.000/50g. Harga per kg sangat tinggi karena kemasan retail kecil.');
addRow($sheet, $r, 'Baking Soda', 'Soda kue (Koepoe-Koepoe)', 'Rp20,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Koepoe-Koepoe soda kue ~Rp5.000/50g. Beli dalam kemasan besar untuk F&B lebih ekonomis.');
addRow($sheet, $r, 'Instant Yeast', 'Ragi instan (Fermipan/Mauripan)', 'Rp60,000', 'per kg (kemasan 100-500g)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Fermipan 100g ~Rp8.000. Mauripan 500g ~Rp35.000. Untuk produksi roti.');
addRow($sheet, $r, 'Active Dry Yeast', 'Ragi aktif kering (Fermipan/Saf)', 'Rp70,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Harga lebih tinggi dari instant yeast. Untuk tradisional.');
addRow($sheet, $r, 'Cocoa Powder', 'Coklat bubuk (Van Houten/Bensdorp)', 'Rp50,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Van Houten ~Rp50.000/kg. Bensdorp premium ~Rp80.000/kg.');
addRow($sheet, $r, 'Gelatin', 'Gelatin bubuk/lembar (Konnyaku/Koepoe)', 'Rp200,000', 'per kg (kemasan retail 25-50g)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Harga per kg tinggi karena kemasan retail kecil. Grosir lebih murah.');
addRow($sheet, $r, 'Agar Agar', 'Agar-agar bubuk (Swallow/Globe)', 'Rp40,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Swallow 7gr ~Rp3.000. Jauh lebih murah dari gelatin.');

addSub($sheet, $r, 'H3 - NUTS & SEEDS');
addRow($sheet, $r, 'Almond', 'Almond imported (Australia/USA)', 'Rp180,000', 'per kg (estimasi)', 'Estimasi harga eceran & grosir', 'Jul 2026', 'Medium', 'Almond import. Harga tergantung bentuk (whole/sliced/flour) & grade.');
addRow($sheet, $r, 'Cashew', 'Mete lokal/goreng', 'Rp120,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Indonesia penghasil mete. Mete lokal lebih murah dari import. Wajar Rp100.000-150.000/kg.');
addRow($sheet, $r, 'Walnut', 'Kenari import (USA/China)', 'Rp200,000,', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Biasanya import. Harga premium.');
addRow($sheet, $r, 'Pistachio', 'Import (USA/Iran)', 'Rp250,000', 'per kg (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Sangat mahal. Import.');
addRow($sheet, $r, 'Hazelnut', 'Import (Turki/Italia)', 'Rp220,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import.');
addRow($sheet, $r, 'Peanut', 'Kacang tanah kupas, lokal', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Lokal sangat murah. Harga Rp20.000-35.000 tergantung kualitas.');
addRow($sheet, $r, 'Sesame Seed', 'Wijen putih/hitam, import/lokal', 'Rp35,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Wijen import (India) cukup murah. Wijen lokal sedikit lebih mahal.');
addRow($sheet, $r, 'Pumpkin Seed', 'Biji labu kupas import', 'Rp120,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import. Harga premium.');
addRow($sheet, $r, 'Sunflower Seed', 'Biji bunga matahari, import', 'Rp70,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import. Tersedia di toko bahan kue.');
addRow($sheet, $r, 'Chia Seed', 'Chia seed import (Mexico/Paraguay)', 'Rp150,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Semakin populer di Indonesia. Harga Rp120.000-200.000/kg tergantung brand.');
addRow($sheet, $r, 'Flaxseed', 'Biji rami/linseed, import', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Health food. Tersedia di toko khusus.');

addSub($sheet, $r, 'H4 - DRIED FRUITS');
addRow($sheet, $r, 'Raisin', 'Kismis (Sultan/Turkey), import', 'Rp60,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Raisin Turkey/Australia Rp50.000-80.000/kg. Grosir lebih murah.');
addRow($sheet, $r, 'Dried Cranberry', 'Cranberry kering import', 'Rp200,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import premium. Jauh lebih mahal dari kismis.');
addRow($sheet, $r, 'Dried Apricot', 'Aprikot kering import', 'Rp150,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import (Turki/Australia).');
addRow($sheet, $r, 'Date', 'Kurma (Saudi/Tunisia), kering', 'Rp70,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Harga tergantung jenis & asal. Kurma Ajwa premium lebih mahal. Sukari/Rotab Rp60.000-90.000.');
addRow($sheet, $r, 'Dried Fig', 'Fig kering import', 'Rp150,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Import (Turki). Harga premium.');

addSub($sheet, $r, 'H5 - BEANS & LEGUMES');
addRow($sheet, $r, 'Red Bean', 'Kacang merah kering, lokal', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Lokal. Harga stabil.');
addRow($sheet, $r, 'Kidney Bean', 'Kacang merah besar, lokal/import', 'Rp28,000,', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Import kecil. Lokal cukup memenuhi.');
addRow($sheet, $r, 'Black Bean', 'Kacang hitam (untuk dessert), import', 'Rp30,000', 'per kg (estimasi)', 'Estimasi tier import/lokal', 'Jul 2026', 'Low', 'Untuk dessert Asia. Tidak terlalu umum.');
addRow($sheet, $r, 'Chickpea', 'Kacang arab (import), kering', 'Rp45,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & import', 'Jul 2026', 'Medium', 'Seratus persen import (India/Australia). Harga Rp35.000-60.000/kg.');
addRow($sheet, $r, 'Lentil', 'Kacang lentil merah/hijau, import', 'Rp35,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & import', 'Jul 2026', 'Medium', 'Import (Kanada/India). Harga Rp25.000-45.000/kg tergantung warna.');
addRow($sheet, $r, 'Green Bean', 'Kacang hijau, lokal', 'Rp18,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Medium', 'Lokal. Harga murah & stabil.');
addRow($sheet, $r, 'Soybean', 'Kedelai lokal/import', 'Rp15,000', 'per kg (estimasi)', 'Estimasi pasar tradisional & import', 'Jul 2026', 'Medium', 'Indonesia import kedelai besar-besaran. Harga tergantung harga kedelai global.');

echo "H done. Row: $r\n";

// ==========================================
// I - OILS & FATS
// ==========================================
addCat($sheet, $r, 'I. OILS & FATS');
addSub($sheet, $r, 'I1 - VEGETABLE OILS');
addRow($sheet, $r, 'Canola Oil', 'Minyak canola, import', 'Rp30,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Import (Australia). Tersedia di supermarket.');
addRow($sheet, $r, 'Soybean Oil', 'Minyak kedelai, lokal/import', 'Rp20,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Kurang umum di Indonesia. Palm oil dominan.');
addRow($sheet, $r, 'Corn Oil', 'Minyak jagung (Mazola)', 'Rp35,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Mazola minyak jagung 1L ~Rp35.000-45.000.');
addRow($sheet, $r, 'Sunflower Oil', 'Minyak bunga matahari, import', 'Rp32,000', 'per liter (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Mulai populer. Harga sedang.');
addRow($sheet, $r, 'Palm Oil', 'Minyak goreng sawit kemasan (Sanco/Barco)', 'Rp20,000', 'per liter (Selina: US$0.91/kg = Rp15.090/kg)', 'Selina Wamucii + PIHPS (minyak goreng)', 'Jul 2026', 'High', 'FAO Vegetable Oil Index: 192.0 poin (+23.3% YoY). Selina: Rp15.090/kg. Harga eceran minyak goreng kemasan ~Rp20.000/L. HET minyak goreng curah Rp15.500/L.');
addRow($sheet, $r, 'Rice Bran Oil', 'Minyak bekatul, lokal/import', 'Rp40,000', 'per liter (estimasi)', 'Estimasi tier premium', 'Jul 2026', 'Low', 'Premium oil. Mulai populer untuk health food.');

addSub($sheet, $r, 'I2 - SPECIALTY OILS');
addRow($sheet, $r, 'Olive Oil Extra Virgin', 'Minyak zaitun EVOO (Borghese/bertolli)', 'Rp150,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Harga tergantung brand & asal. Borghese ~Rp100.000-150.000. Impor Italia lebih mahal.');
addRow($sheet, $r, 'Olive Oil Pure', 'Minyak zaitun pure (Borghese)', 'Rp110,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Sedikit lebih murah dari EVOO. Untuk cooking.');
addRow($sheet, $r, 'Avocado Oil', 'Minyak alpukat, import premium', 'Rp120,000', 'per liter (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Premium oil import. Harga tinggi.');
addRow($sheet, $r, 'Sesame Oil', 'Minyak wijen (Lee Kum Kee/Kadoya)', 'Rp80,000', 'per liter (kemasan 200-500ml)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Lee Kum Kee 500ml ~Rp70.000-90.000. Harga per liter dihitung dari kemasan botol.');
addRow($sheet, $r, 'Peanut Oil', 'Minyak kacang tanah, import', 'Rp35,000', 'per liter (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Tidak terlalu umum di Indonesia.');
addRow($sheet, $r, 'Grapeseed Oil', 'Minyak biji anggur, import', 'Rp60,000', 'per liter (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Mulai tersedia di supermarket besar.');
addRow($sheet, $r, 'Coconut Oil', 'Minyak kelapa murni/VCO, lokal', 'Rp50,000', 'per liter (VCO) / Rp25,000 (minyak kelapa biasa)', 'Selina Wamucii (US$2.23/kg = Rp37.213/kg) + pasar tradisional', 'Jul 2026', 'Medium', 'Selina Wamucii: Rp37.213/kg (May 2026). VCO lebih mahal. Minyak kelapa curah lebih murah.');
addRow($sheet, $r, 'Truffle Oil', 'Minyak truffle, import premium', 'Rp500,000', 'per liter (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Sangat mahal. Truffle oil buatan (aroma) lebih murah dari truffle oil asli.');

addSub($sheet, $r, 'I3 - ANIMAL FATS');
addRow($sheet, $r, 'Beef Tallow', 'Lemak sapi (gajih), lokal', 'Rp25,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Low', 'Bisa order ke tukang daging langganan. Harga murah.');
addRow($sheet, $r, 'Chicken Fat', 'Lemak ayam, lokal', 'Rp15,000', 'per kg (estimasi)', 'Estimasi pasar tradisional', 'Jul 2026', 'Low', 'Bisa dapat gratis atau murah dari hasil rendering sendiri.');
addRow($sheet, $r, 'Duck Fat', 'Lemak bebek, lokal/import', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier premium', 'Jul 2026', 'Low', 'Harus render sendiri atau beli import dalam kaleng. Harga premium.');
addRow($sheet, $r, 'Lard', 'Lemak babi, lokal', 'Rp30,000', 'per kg (estimasi)', 'Estimasi pasar tradisional non-muslim', 'Jul 2026', 'Low', 'Untuk kebutuhan spesifik. Harga tergantung daerah.');

addSub($sheet, $r, 'I4 - SHORTENING & COOKING FAT');
addRow($sheet, $r, 'Vegetable Shortening', 'Shortening/Palmvita/Amanda', 'Rp25,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Palmvita pastry margarine ~Rp22.000-30.000/kg. Untuk bakery & pastry.');
addRow($sheet, $r, 'Frying Shortening', 'Shortening khusus goreng', 'Rp22,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Untuk deep frying. Biasanya palm oil based.');

echo "I done. Row: $r\n";

// ==========================================
// J - BEVERAGES
// ==========================================
addCat($sheet, $r, 'J. BEVERAGES');
addSub($sheet, $r, 'J1 - COFFEE');
addRow($sheet, $r, 'Arabica Beans', 'Biji kopi arabika (Gayo/Toraja), green bean', 'Rp100,000', 'per kg (farmgate US$6.95/kg = Rp115.833)', 'Selina Wamucii (global benchmark) + harga pasar specialty Indonesia', 'Jul 2026', 'Medium', 'Farmgate generic US$2.45/kg (Rp40.773). Arabica specialty: Rp80.000-150.000/kg green bean. Harga sangat tergantung grade.');
addRow($sheet, $r, 'Robusta Beans', 'Biji kopi robusta (Lampung/Jawa), green bean', 'Rp45,000', 'per kg (farmgate US$3.67/kg = Rp61.167)', 'Selina Wamucii (global benchmark) + pasar tradisional', 'Jul 2026', 'Medium', 'Robusta lebih murah dari arabica. Green bean robusta Lampung Rp35.000-55.000/kg.');
addRow($sheet, $r, 'Espresso Blend', 'Campuran roasted bean untuk espresso', 'Rp120,000', 'per kg (roasted)', 'Estimasi harga roastery lokal', 'Jul 2026', 'Medium', 'Roasted blend Rp100.000-150.000/kg tergantung komposisi arabica/robusta.');
addRow($sheet, $r, 'Instant Coffee', 'Kopi instan (Nescafe/Torabika)', 'Rp80,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Nescafe classic 200gr ~Rp40.000. Harga per kg untuk grosir.');

addSub($sheet, $r, 'J2 - TEA');
addRow($sheet, $r, 'Green Tea', 'Teh hijau (Sosro/Java), celup/bubuk', 'Rp50,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Teh hijau lokal Indonesia cukup murah. Untuk grade premium (Gyokuro/Sencha) import Jepang lebih mahal.');
addRow($sheet, $r, 'Black Tea', 'Teh hitam (Java/Teh Bendera), celup/bubuk', 'Rp40,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Teh hitam lokal untuk minuman umum. Harga murah.');
addRow($sheet, $r, 'Oolong', 'Teh oolong, lokal/import', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier premium', 'Jul 2026', 'Low', 'Teh oolong premium dari pegunungan Jawa atau import Taiwan.');
addRow($sheet, $r, 'Jasmine Tea', 'Teh melati (Java/2 Tang)', 'Rp50,000', 'per kg (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Sangat populer di Indonesia. Harga terjangkau.');
addRow($sheet, $r, 'Earl Grey', 'Teh earl grey (import)', 'Rp80,000', 'per kg (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Teh hitam bergamot. Import (Twinings/Lipton) lebih mahal.');
addRow($sheet, $r, 'Matcha', 'Matcha bubuk (Jepang), premium', 'Rp500,000', 'per kg (dari kemasan 30-100gr)', 'Estimasi tier import Jepang premium', 'Jul 2026', 'Medium', 'Matcha sangat mahal karena proses produksi. Ceremonial grade: Rp500.000-1.500.000/kg. Culinary grade lebih murah.');

addSub($sheet, $r, 'J3 - JUICE');
addRow($sheet, $r, 'Orange Juice', 'Jus jeruk segar/siap minum (ABC/Buavita)', 'Rp25,000', 'per liter', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Buavita 1L ~Rp22.000-28.000. Konsentrat lebih murah.');
addRow($sheet, $r, 'Apple Juice', 'Jus apel (ABC/Buavita)', 'Rp25,000', 'per liter', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Harga setara jus jeruk.');
addRow($sheet, $r, 'Pineapple Juice', 'Jus nanas (ABC)', 'Rp22,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Tersedia di supermarket. Harga sedikit lebih murah dari jeruk.');
addRow($sheet, $r, 'Lemon Juice', 'Jus lemon botol (ReaLemon)', 'Rp50,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'ReaLemon botol ~Rp40.000-60.000/L. Jus lemon segar lebih murah.');
addRow($sheet, $r, 'Lime Juice', 'Jus jeruk nipis, segar/botol', 'Rp40,000,', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Biasanya perasan segar. Harga tergantung musim.');
addRow($sheet, $r, 'Tomato Juice', 'Jus tomat (ABC)', 'Rp20,000', 'per liter (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Low', 'Kurang populer. Tersedia di supermarket.');

addSub($sheet, $r, 'J4 - SYRUP');
addRow($sheet, $r, 'Simple Syrup', 'Sirup gula (homemade)', 'Rp15,000', 'per liter (estimasi biaya gula)', 'Estimasi biaya produksi (gula + air)', 'Jul 2026', 'Medium', 'Murah. Campuran gula 1:1 dengan air. Biaya dominan di gula.');
addRow($sheet, $r, 'Vanilla Syrup', 'Sirup vanila (homemade/Monin)', 'Rp80,000', 'per liter (Monin import), homemade ~Rp25,000', 'Estimasi harga eceran/produksi', 'Jul 2026', 'Medium', 'Monin 750ml ~Rp120.000. Homemade dengan gula + vanilla extract lebih murah.');
addRow($sheet, $r, 'Caramel Syrup', 'Sirup karamel (Monin/Torani)', 'Rp100,000', 'per liter (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Monin/Torani premium syrup. Harga import.');
addRow($sheet, $r, 'Hazelnut Syrup', 'Sirup hazelnut (Monin/Torani)', 'Rp100,000', 'per liter (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Untuk coffee shop. Monin 1L ~Rp150.000-200.000.');
addRow($sheet, $r, 'Grenadine', 'Sirup delima merah (Monin)', 'Rp90,000', 'per liter (estimasi)', 'Estimasi tier import', 'Jul 2026', 'Low', 'Untuk mocktail & cocktail.');
addRow($sheet, $r, 'Maple Syrup', 'Sirup maple (import Kanada)', 'Rp250,000', 'per liter (estimasi)', 'Estimasi tier import premium', 'Jul 2026', 'Low', 'Grade A maple syrup import. Harga premium.');

addSub($sheet, $r, 'J5 - SOFT DRINKS & MIXERS');
addRow($sheet, $r, 'Soda Water', 'Air soda (Club/Aqua Soda)', 'Rp10,000', 'per botol 380ml', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Club soda 380ml ~Rp6.000-10.000. Grosir case lebih murah.');
addRow($sheet, $r, 'Tonic Water', 'Air tonic (Schweppes)', 'Rp12,000', 'per botol 300ml', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Schweppes Tonic 300ml ~Rp10.000-15.000.');
addRow($sheet, $r, 'Ginger Ale', 'Brewed ginger ale (Schweppes)', 'Rp12,000', 'per botol 300ml', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Schweppes Ginger Ale ~Rp10.000-15.000.');
addRow($sheet, $r, 'Cola', 'Coca Cola (botol/kaleng)', 'Rp12,000', 'per botol 390ml (grosir case ~Rp8.000)', 'Estimasi harga eceran', 'Jul 2026', 'High', 'Harga grosir/nett untuk F&B. Tergantung volume.');
addRow($sheet, $r, 'Lemon Lime Soda', 'Sprite (botol/kaleng)', 'Rp12,000', 'per botol 390ml (grosir case ~Rp8.000)', 'Estimasi harga eceran', 'Jul 2026', 'High', 'Harga grosir/nett untuk F&B.');
addRow($sheet, $r, 'Sparkling Water', 'Air sparkling (Aqua/Aura)', 'Rp8,000', 'per botol 500ml (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Aqua sparkling 500ml ~Rp6.000-10.000. Aura sparkling lebih murah.');
addRow($sheet, $r, 'Club Soda', 'Club soda (F&N/Redds)', 'Rp8,000', 'per botol 380ml (estimasi)', 'Estimasi harga eceran', 'Jul 2026', 'Medium', 'Setara soda water.');

echo "J done. Final row: " . ($r - 1) . "\n";

// ==========================================
// WRITE TO FILE
// ==========================================
echo "\nWriting to file...\n";

// Copy to DATABASE folder
$outputFile = 'D:/PROJECT/SEASONALITY SYSTEM/DATABASE/COGS_Harga_Supplier_Database_UPDATED.xlsx';
$writer = new Xlsx($spreadsheet);
$writer->save($outputFile);

echo "SUCCESS! File saved to: $outputFile\n";
echo "Total rows written: " . ($r - $lastRow) . "\n";
echo "\nCopy complete. You can now open the file in Excel.\n";
