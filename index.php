<?php

function readData()
{
    $file = "inventory.json";
    if(!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $data = file_get_contents($file);
    return json_decode($data, true);
}

function saveData ($data)
{
    file_put_contents(
        "inventory.json",
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
}

$errors = [];

if (isset($_POST["tambah"])) {
    $namamakanan = $_POST["namamakanan"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $deskripsi = $_POST["deskripsi"];

    if ($namamakanan == "") {
        $errors[]= "nama makanan wajib diisi.";
    }

    if ($foto == "") {
        $errors[] = "URL foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    } else {
        $allowedExtensions = ["jpg"];
        $ext = strtolower(
            pathinfo(parse_url($foto, PHP_URL_PATH),
            PATHINFO_EXTENSION
            )
        );

        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg";
        }
    }

    if(empty($errors)) {
        $data = readData();

        $data[] = [
            "id" => time(),
            "namamakanan" => $namamakanan,
            "foto" => $foto,
            "kategori" => $kategori,
            "deskripsi" => $deskripsi
        ];

        saveData($data);
        header("Location: index.php");
        exit;
    }
}

    if (isset($_GET["hapus"])) {
        $id = $_GET["hapus"];
        $data = readData();

        $data = array_filter($data, function ($item) use ($id) {
            return $item["id"] != $id;
        });
        saveData(array_values($data));
        header("Location: index.php");
        exit;
    }

    $data = readData();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Recipe Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container py-5">
    <h1 class="mb-4">Mini Recipe Gallery</h1>
    
    <div class="card mb-4">
      <div class="card-body">
        <?php if (!empty($errors)) : ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $error) : ?>
                <li><?= $error ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="" method="POST">
          <div class="mb-3">
            <input
              type="text" 
              name="namamakanan"
              class="form-control"
              placeholder="Nama Makanan(contoh: Nasi Goreng)" />
          </div>

          <div class="mb-3">
            <input
              type="text"
              name="foto"
              class="form-control"
              placeholder="Link Gambar .jpg" />
          </div>

          <div class="mb-3">
            <select name="kategori" class="form-select">
              <option value="MakananBerat">MakananBerat</option>
              <option value="Snack">Snack</option>
              <option value="Minuman">Minuman</option>
            </select>
          </div>

          <div class="mb-3">
            <textarea name="deskripsi" class="form-control shadow-sm" style="border-radius:10px;" rows="3" placeholder="Deskripsi Singkat Resep"></textarea>
          </div>

          <button
            type="submit"
            name="tambah"
            class="btn btn-md bg-success text-white w-100">
            Simpan
          </button>

        </form>
      </div>
    </div>

    <div class="mb-4">
      <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
      <button class="btn btn-primary filter-btn" data-filter="MakananBerat">MakananBerat</button>
      <button class="btn btn-primary filter-btn" data-filter="Snack">Snack</button>
      <button class="btn btn-primary filter-btn" data-filter="Minuman">Minuman</button>
    </div>

    <div class="row">
      <?php foreach ($data as $item) : ?>
        <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

          <div class="card h-100 shadow-md">
            <img
              src="<?= $item["foto"] ?>"
              style="height: 200px; object-fit: cover;" />

            <div class="card-body text-center">
              <h4 class="card-title"><?= $item["namamakanan"] ?></h4>
              <h5 class="text-body-secondary"><?= $item["kategori"] ?></h5><br>
              <p class="text-body-secondary mb-1"><?= $item["deskripsi"] ?></p><br>

              <a href="?hapus=<?= $item['id'] ?>"
                class="btn btn-sm btn-danger"
                onclick="return confirm('Yakin ingin menghapus?')">
                Hapus
              </a>
            </div>
          </div>

        </div>
      <?php endforeach; ?>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
      document.querySelectorAll(".filter-btn").forEach((button) => {
        button.addEventListener("click", function() {
          let kategori = this.dataset.filter;

          document.querySelectorAll(".card-item").forEach((card) => {

            if (kategori === "Semua" || card.dataset.kategori === kategori) {
              card.style.display = "block";
            } else {
              card.style.display = "none";
            }

          });
        });
      });
    </script>
</body>
</html>