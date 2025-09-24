<?php include 'header.php'; ?>

<h2>Form Kehadiran</h2>

<?php
// Simpan kehadiran di file txt
$file = "data.txt";

// Jika form di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST["nama"]);
    $kehadiran = htmlspecialchars($_POST["kehadiran"]);
    $tujuan = htmlspecialchars($_POST["tujuan"]);
    $peradaban = htmlspecialchars($_POST["peradaban"]);
    
    $data = $nama . " | " . $kehadiran . " | " . $tujuan . " | " . $peradaban . "\n";
    file_put_contents($file, $data, FILE_APPEND);
    echo "<div class='alert alert-success'>Data berhasil disimpan!</div>";
}
?>

<form method="POST" class="mb-4">
  <div class="mb-3">
    <label class="form-label">Nickname Game</label>
    <input type="text" name="nama" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Kehadiran Projek</label>
    <select name="kehadiran" class="form-select" required>
      <option value="Ikut">Ikut</option>
      <option value="Tidak">Tidak</option>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Tujuan Kerajaan</label>
    <select name="tujuan" class="form-select" required>
      <option value="Fokus Perang">⚔️ Fokus Perang</option>
      <option value="Fokus Bertahan">🛡️ Fokus Bertahan</option>
      <option value="Fokus Ekonomi">💰 Fokus Ekonomi (Seller RSS)</option>
      <option value="Fokus Eksplorasi">🌍 Fokus Eksplorasi (Migrasi. No sleeper)</option>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Pilih Peradaban</label>
    <select name="peradaban" class="form-select" required>
      <option value="China">🏯 China – Bonus pembangunan cepat</option>
      <option value="Spanyol">⚔️ Spanyol – Bonus serangan kavaleri</option>
      <option value="Arab">🕌 Arab – Bonus serangan pasukan kavaleri & rally</option>
      <option value="Korea">🎯 Korea – Bonus serangan panah & recovery</option>
      <option value="Inggris">🛡️ Inggris – Bonus pasukan pemanah & gathering</option>
      <option value="Roma">🗡️ Roma – Bonus infanteri & kecepatan marching</option>
      <option value="Jerman">⚒️ Jerman – Bonus regenerasi action point</option>
      <option value="Perancis">🌹 Perancis – Bonus healing & pasukan banyak</option>
      <option value="Viking">⚔️ Viking – Infanteri kuat & bonus serangan</option>
      <option value="Jepang">⛩️ Jepang – Balanced, cepat berkembang</option>
    </select>
  </div>

  <button type="submit" class="btn btn-primary">Submit</button>
</form>

<h3>Daftar Kehadiran</h3>
<table class="table table-bordered">
  <thead class="table-dark">
    <tr>
      <th>Nama</th>
      <th>Kehadiran</th>
      <th>Tujuan Kerajaan</th>
      <th>Peradaban</th>
    </tr>
  </thead>
  <tbody>
    <?php
    if (file_exists($file)) {
        $rows = file($file, FILE_IGNORE_NEW_LINES);
        foreach ($rows as $row) {
            list($nama, $kehadiran, $tujuan, $peradaban) = explode(" | ", $row);
            echo "<tr>
                    <td>$nama</td>
                    <td>$kehadiran</td>
                    <td>$tujuan</td>
                    <td>$peradaban</td>
                  </tr>";
        }
    }
    ?>
  </tbody>
</table>

<hr>
<h3>📖 Info Peradaban di Rise of Kingdoms</h3>
<ul>
  <li><b>China</b> 🏯 → Cocok untuk pemula, bonus pembangunan cepat.</li>
  <li><b>Spanyol</b> ⚔️ → Kuat di kavaleri & farming resource.</li>
  <li><b>Arab</b> 🕌 → Fokus rally & pasukan kavaleri.</li>
  <li><b>Korea</b> 🎯 → Bonus pemanah & recovery rumah sakit.</li>
  <li><b>Inggris</b> 🛡️ → Pemanah kuat & gathering cepat.</li>
  <li><b>Roma</b> 🗡️ → Infanteri solid, bagus untuk tank.</li>
  <li><b>Jerman</b> ⚒️ → Farming barbarian & regenerasi AP cepat.</li>
  <li><b>Perancis</b> 🌹 → Bagus untuk healing & late game.</li>
  <li><b>Viking</b> ⚔️ → Infanteri barbar, cocok untuk perang KvK.</li>
  <li><b>Jepang</b> ⛩️ → Serbaguna, cocok untuk pemula.</li>
</ul>

<?php include 'footer.php'; ?>
