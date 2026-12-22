@extends('layouts.admin')

@section('title', 'Manajemen Akun Mahasiswa & Dosen')
@section('page_title', 'Manajemen Akun Mahasiswa & Dosen')
@section('page_subtitle', 'Pembuatan dan pengelolaan akun peminjam oleh Bagian Akademik (kolom NIM & NIDN/NIP terpisah)')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex flex-wrap gap-2">
        <select name="role" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            <option value="all" {{ $roleFilter === 'all' ? 'selected' : '' }}>Semua Peminjam (Mahasiswa & Dosen)</option>
            <option value="mahasiswa" {{ $roleFilter === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa (NIM)</option>
            <option value="dosen" {{ $roleFilter === 'dosen' ? 'selected' : '' }}>Dosen (NIDN / NIP)</option>
        </select>
        <div class="input-group input-group-sm" style="width: 260px;">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama, NIM, NIDN/NIP...">
            <button class="btn btn-outline-purple" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>

    <button type="button" class="btn btn-purple btn-sm px-3" data-bs-toggle="modal" data-bs-target="#createUserModal">
        <i class="bi bi-person-plus-fill me-1"></i>Buat Akun Peminjam Baru
    </button>
</div>

<div class="card-academic p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Role</th>
                    <th>NIM (Mahasiswa)</th>
                    <th>NIDN / NIP (Dosen)</th>
                    <th>Program Studi / Unit</th>
                    <th>Status</th>
                    <th>Pinjaman</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $u->name }}</div>
                            @if($u->email)
                                <div class="text-body-secondary" style="font-size: 0.76rem;">{{ $u->email }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $u->role === 'dosen' ? 'text-bg-info' : 'bg-purple-soft' }}">
                                {{ $u->roleLabel() }}
                            </span>
                        </td>
                        <td>
                            @if($u->nim)
                                <code>{{ $u->nim }}</code>
                            @else
                                <span class="text-body-secondary">—</span>
                            @endif
                        </td>
                        <td>
                            @if($u->nidn_nip)
                                <code>{{ $u->nidn_nip }}</code>
                            @else
                                <span class="text-body-secondary">—</span>
                            @endif
                        </td>
                        <td>{{ $u->department ?: '-' }}</td>
                        <td>
                            <span class="badge {{ $u->is_active ? 'badge-status-approved' : 'badge-status-rejected' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>{{ $u->bookings_count }}x</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-purple py-1 px-2"
                                    data-bs-toggle="modal" data-bs-target="#editUserModal{{ $u->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2"
                                    data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $u->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Edit User -->
                    <div class="modal fade" id="editUserModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <form class="modal-content" action="{{ route('admin.users.update', $u) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Ubah Akun {{ $u->roleLabel() }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Role Pengguna *</label>
                                        <select name="role" class="form-select role-selector" data-target-prefix="edit{{ $u->id }}" required>
                                            <option value="mahasiswa" {{ $u->role === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                            <option value="dosen" {{ $u->role === 'dosen' ? 'selected' : '' }}>Dosen</option>
                                        </select>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label small fw-semibold">Nama Lengkap *</label>
                                        <input type="text" name="name" value="{{ $u->name }}" class="form-control" required>
                                    </div>

                                    <div class="col-md-6" id="edit{{ $u->id }}_nim_box" style="{{ $u->role === 'mahasiswa' ? '' : 'display:none;' }}">
                                        <label class="form-label small fw-semibold">NIM Mahasiswa (Digunakan untuk Login) *</label>
                                        <input type="text" name="nim" value="{{ $u->nim }}" class="form-control">
                                    </div>

                                    <div class="col-md-6" id="edit{{ $u->id }}_nidn_box" style="{{ $u->role === 'dosen' ? '' : 'display:none;' }}">
                                        <label class="form-label small fw-semibold">NIDN / NIP Dosen (Digunakan untuk Login) *</label>
                                        <input type="text" name="nidn_nip" value="{{ $u->nidn_nip }}" class="form-control">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Program Studi / Jurusan</label>
                                        <input type="text" name="department" value="{{ $u->department }}" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Email Kampus</label>
                                        <input type="email" name="email" value="{{ $u->email }}" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Reset Kata Sandi (Opsional)</label>
                                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti">
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeUser{{ $u->id }}" {{ $u->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label small fw-semibold" for="activeUser{{ $u->id }}">Izinkan akun ini login dan meminjam ruangan</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 rounded-3 bg-purple-soft">
                                            <label class="form-label small fw-bold mb-1">Keterangan Perubahan Data Akun *</label>
                                            <input type="text" name="confirmation_note" class="form-control form-control-sm" placeholder="Contoh: Koreksi prodi / reset kata sandi peminjam" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-sm btn-purple">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Modal Hapus User -->
                    <div class="modal fade" id="deleteUserModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form class="modal-content" action="{{ route('admin.users.destroy', $u) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold text-danger">Hapus Akun Peminjam</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="small">Hapus akun <strong>{{ $u->name }} ({{ $u->identityLabel() }}: {{ $u->identityValue() }})</strong>?</p>
                                    <label class="form-label small fw-semibold">Alasan Penghapusan *</label>
                                    <input type="text" name="confirmation_note" class="form-control" placeholder="Contoh: Mahasiswa telah lulus / nonaktif" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-sm btn-danger">Ya, Hapus Akun</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-body-secondary">Belum ada data akun Mahasiswa atau Dosen.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Buat Akun Baru -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Buat Akun Mahasiswa / Dosen Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kategori Akun (Role) *</label>
                    <select name="role" class="form-select role-selector" data-target-prefix="create" required>
                        <option value="mahasiswa">Mahasiswa (Menggunakan NIM)</option>
                        <option value="dosen">Dosen (Menggunakan NIDN / NIP)</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Nama Lengkap beserta Gelar (untuk Dosen) *</label>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama resmi" required>
                </div>

                <div class="col-md-6" id="create_nim_box">
                    <label class="form-label small fw-semibold">NIM Mahasiswa (Identitas Login) *</label>
                    <input type="text" name="nim" class="form-control" placeholder="Contoh: 230101015">
                </div>

                <div class="col-md-6" id="create_nidn_box" style="display:none;">
                    <label class="form-label small fw-semibold">NIDN / NIP Dosen (Identitas Login) *</label>
                    <input type="text" name="nidn_nip" class="form-control" placeholder="Contoh: 0415078802">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Program Studi / Jurusan</label>
                    <input type="text" name="department" class="form-control" placeholder="Contoh: Teknik Informatika">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Email (Opsional)</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@kampus.ac.id">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Kata Sandi Awal *</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-3 bg-purple-soft">
                        <label class="form-label small fw-bold mb-1"><i class="bi bi-shield-check me-1"></i>Keterangan Verifikasi Pembuatan Akun *</label>
                        <input type="text" name="confirmation_note" class="form-control form-control-sm" placeholder="Contoh: Registrasi mahasiswa aktif semester ganjil" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-purple">Buat Akun Peminjam</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.role-selector').forEach(function (sel) {
        sel.addEventListener('change', function () {
            const prefix = this.getAttribute('data-target-prefix');
            const nimBox = document.getElementById(prefix + '_nim_box');
            const nidnBox = document.getElementById(prefix + '_nidn_box');
            if (this.value === 'mahasiswa') {
                nimBox.style.display = '';
                nidnBox.style.display = 'none';
            } else {
                nimBox.style.display = 'none';
                nidnBox.style.display = '';
            }
        });
    });
</script>
@endpush
