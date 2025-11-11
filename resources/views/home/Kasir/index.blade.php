@extends('layouts.master');
@section('title', 'kasir');
@section('content')

<div class="pc-container">
  <div class="pc-content">

    <!-- [ Main Content ] start -->
    <div class="row">
      <div class="col-md-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <h6 class="mb-2 f-w-400 text-muted">Total Kasir</h6>
            <h4 class="mb-3">{{ count($kasir) }} <span class="badge bg-light-primary border border-primary"><i
                  class="ti ti-users"></i></span></h4>
            <p class="mb-0 text-muted text-sm">Jumlah kasir yang terdaftar di sistem</p>
          </div>
        </div>
      </div>
    </div>
    <!-- [ Main Content ] end -->

    <!-- [ Tabel Data Kasir ] -->
    <div class="row mt-4">
      <div class="col-md-12">

        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <h5 class="mb-3">
            Daftar Anggota Kasir
            <a class="btn btn-primary" href="{{ route('kasir.create')}}"><i class="fa-solid fa-plus"></i> Tambah Kasir</a>
        </h5>
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover align-middle shadow-sm rounded-3">
                <thead class="table-warning text-dark fw-semibold text-center">
                  <tr>
                    <th>No</th>
                    <th>Nama Kasir</th>
                    <th>Username</th>
                    <th>Password (Hashed)</th>
                    <th>No Telepon</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($kasir as $k)
                    <tr class="text-center">
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $k->nama_kasir }}</td>
                      <td>{{ $k->username }}</td>
                      <td class="text-muted small" style="max-width:200px; overflow-x:auto; white-space:nowrap;">
                        {{ $k->password }}
                      </td>
                      <td>{{ $k->no_telp }}</td>
                      <td>
                        <div class="action-buttons d-flex justify-content-center gap-2">
                          <a href="{{ route('kasir.edit', $k->id) }}" class="btn btn-sm btn-warning px-3"><i class="bi bi-pencil-square"></i>Edit</a>

                          <!-- Tombol buka modal -->
                          <button type="button" class="btn btn-sm btn-danger px-3" onclick="confirmDelete({{ $k->id }}, '{{ $k->nama_kasir }}')">
                            <i class="bi bi-trash"></i>Hapus
                          </button>
                        </div>
                      </td>
                    </tr>


                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

@endsection

<script>
function confirmDelete(id, nama) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: `Anda akan menghapus kasir "${nama}". Tindakan ini tidak dapat dibatalkan!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Buat form dan submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/kasir/hapus/${id}`;
            form.style.display = 'none';

            // CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);

            // Method DELETE
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            form.appendChild(methodField);

            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
