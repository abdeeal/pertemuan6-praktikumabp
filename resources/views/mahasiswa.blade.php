<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Praktikum AJAX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">

    <div class="container">
        <h1 class="text-center mb-4">Data Mahasiswa Aktif</h1>
        
        <div class="text-center mb-5">
            <button id="btnTampil" class="btn btn-primary btn-lg">Tampilkan Data</button>
        </div>

        <div id="areaData" class="row">
            </div>
    </div>

    <script>
        document.getElementById('btnTampil').addEventListener('click', function() {
            // Mengambil data dari endpoint route '/get-mahasiswa'
            fetch('/get-mahasiswa')
                .then(response => response.json())
                .then(data => {
                    const areaData = document.getElementById('areaData');
                    
                    // Bersihkan area sebelum mengisi data baru
                    areaData.innerHTML = ''; 

                    // Looping data mahasiswa dan buat elemen Card
                    data.forEach(mhs => {
                        const card = `
                            <div class="col-md-4 mb-4">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">${mhs.nama}</h5>
                                        <h6 class="card-subtitle mb-3 text-muted">NIM: ${mhs.nim}</h6>
                                        <p class="card-text">
                                            <strong>Kelas:</strong> ${mhs.kelas} <br>
                                            <strong>Prodi:</strong> ${mhs.prodi}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `;
                        // Masukkan card ke dalam area
                        areaData.innerHTML += card;
                    });
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    alert('Gagal mengambil data mahasiswa.');
                });
        });
    </script>

</body>
</html>