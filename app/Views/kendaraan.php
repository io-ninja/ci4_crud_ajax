<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="p-3 mb-2 bg-primary text-center text-white">
      <h1>Kendaraan Ku</h1>
    </div>
    
    <div class="container mt-4">
      <h2>Data Kendaraan</h2>
      <div class="p-2 mb-2 bg-light text-end">
          <button type="button" class="btn btn-primary" id="btn-tambah">Tambah Data</button>
      </div>

      <table class="table table-bordered" id="table_kendaraan">
        <thead>
          <tr>
            <th>No</th>
            <th>Nomor Kendaraan</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Keterangan</th>
            <th>Tanggal Dibuat</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>

    <!-- Form Modal -->
    <form id="form_kendaraan">
        <div class="modal fade" id="kendaraanModal" tabindex="-1" aria-labelledby="kendaraanModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="kendaraanModalLabel">Form Kendaraan</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_kendaraan" id="id_kendaraan" value="" />
                    <div class="mb-3">
                        <label for="no_kendaraan" class="form-label">Nomor Kendaraan<sup class="text-danger">*</sup></label>
                        <input type="text" class="form-control" id="no_kendaraan" name="no_kendaraan" placeholder="H 1234 ABC" required />
                    </div>
                    <div class="mb-3">
                        <label for="lat" class="form-label">Latitude</label>
                        <input type="text" class="form-control" id="lat" name="lat" placeholder="106.12345">
                    </div>
                    <div class="mb-3">
                        <label for="lon" class="form-label">Longitude</label>
                        <input type="text" class="form-control" id="lon" name="lon" placeholder="-10.12345">
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                </div>
            </div>
        </div>
    </form>
    <!-- Form Modal -->

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script>
        var baseUrl = window.location.href;

        $(document).ready(function() {
            $('#btn-tambah').click(function() {
                $('#form_kendaraan')[0].reset();
                $('#id_kendaraan').val('');
                $('#kendaraanModal').modal('show');
            });

            $('#form_kendaraan').submit(function(e) {
                e.preventDefault();
                submitData();
                $('#kendaraanModal').modal('hide');
                showData();
            });

            deleteData();
            showData();
        });

        $(document).on("click", ".btn-edit", function() {
            let id = $(this).data('id');
            // Fetch data kendaraan berdasarkan ID dan isi form
            var settings = {
                "url": `${baseUrl}/read?id=${id}`,
                "method": "GET",
                "timeout": 0,
            };

            $.ajax(settings).done(function (response) {
                if (response.status === false) {
                    alert(response.message);
                    return;
                } else {
                    let data = response.data;
                    $('#form_kendaraan')[0].reset();
                    $('#id_kendaraan').val(data.id);
                    $('#no_kendaraan').val(data.no_kendaraan);
                    $('#lat').val(data.lat);
                    $('#lon').val(data.lon);
                    $('#keterangan').val(data.keterangan);
                    $('#kendaraanModal').modal('show');
                }
            });
        });

        function deleteData() {
            $(document).on("click", ".btn-delete", function() {
                let id = $(this).data('id');
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    $.ajax({
                        url: `${baseUrl}/delete`,
                        type: 'POST',
                        data: { id: id },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status) {
                                alert(response.message);
                                showData();
                            } else {
                                alert(response.message);
                            }
                        }
                    });
                }
            });
        }

        function showData() {
            $.ajax({
                url: `${baseUrl}/list`,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    let tbody = '';
                    if (response.status) {
                        $.each(response.data, function(index, kendaraan) {
                            tbody += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${kendaraan.no_kendaraan}</td>
                                    <td>${kendaraan.lat}</td>
                                    <td>${kendaraan.lon}</td>
                                    <td>${kendaraan.keterangan}</td>
                                    <td>${kendaraan.created_at}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning btn-edit" data-id="${kendaraan.id}">Edit</button>
                                        <button class="btn btn-sm btn-danger btn-delete" data-id="${kendaraan.id}">Hapus</button>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        tbody = `<tr><td colspan="5" class="text-center">${response.message}</td></tr>`;
                    }
                    $('#table_kendaraan tbody').html(tbody);
                }
            });
        }

        function submitData() {
            let id = $('#id_kendaraan').val();
            let no_kendaraan = $('#no_kendaraan').val();
            let lat = $('#lat').val();
            let lon = $('#lon').val();
            let keterangan = $('#keterangan').val();

            let form = new FormData();
            form.append("no_kendaraan", no_kendaraan);
            form.append("lat", lat);
            form.append("lon", lon);
            form.append("keterangan", keterangan);

            let url = `${baseUrl}/create`;
            if (id !== '') {
                url = `${baseUrl}/update`;
                form.append("id", id);
            }

            let settings = {
                "url": url,
                "method": "POST",
                "timeout": 0,
                "processData": false,
                "mimeType": "multipart/form-data",
                "contentType": false,
                "data": form
            };

            $.ajax(settings).done(function (response) {
                response = JSON.parse(response);
                console.log(response);
                if (response.status) {
                    alert(response.message);
                } else {
                    alert(response.message);
                }
            });
        }
    </script>

  </body>
</html>