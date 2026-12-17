<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Pesanan Souvenir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4" style="max-width: 600px;">
        <h3 class="mb-4">Form Pesanan Souvenir</h3>
        <form>
            <div class="mb-3">
                <label class="form-label">Nama penerima</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama penerima">
            </div>
            <div class="mb-3">
                <label class="form-label">Provinsi</label>
                <select id="provinsi" name="provinsi" class="form-select">
                    <option value="">Pilih provinsi</option>
                    @foreach ($provinsi as $p)
                        <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Kota / Kabupaten</label>
                <select id="kota" name="kota" class="form-select">
                    <option value="">Pilih kota</option>
                </select>
            </div>
        </form>
    </div>

    <script>
    document.getElementById('provinsi')
        .addEventListener('change', async function () {
            const kota = document.getElementById('kota');
            kota.innerHTML = '<option value="">Memuat...</option>';
            const res = await fetch('/pesan/kota/' + this.value);
            const data = await res.json();
            kota.innerHTML = '<option value="">Pilih kota</option>';
            data.forEach(k => {
                kota.innerHTML += `<option value="${k.id}">${k.name}</option>`;
            });
        });
    </script>
</body>
</html>