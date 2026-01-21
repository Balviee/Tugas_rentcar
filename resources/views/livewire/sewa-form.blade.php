<div>
    @if ($inline)
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Form Sewa Mobil</h5>

                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form wire:submit.prevent="store">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" wire:model.defer="nama" class="form-control">
                        @error('nama')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ponsel</label>
                        <input type="text" wire:model.defer="ponsel" class="form-control">
                        @error('ponsel')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea wire:model.defer="alamat" class="form-control"></textarea>
                        @error('alamat')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pesan</label>
                        <input type="date" wire:model="tgl_pesan" class="form-control">
                        @error('tgl_pesan')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lama (hari)</label>
                        <input type="number" min="1" wire:model="lama" class="form-control">
                        @error('lama')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga per hari</label>
                        <input type="text" wire:model="harga" readonly class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <input type="text" wire:model="total" readonly class="form-control">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Sewa Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal -->
    <div class="modal fade" id="sewaModal" tabindex="-1" aria-labelledby="sewaModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form wire:submit.prevent="store" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sewaModalLabel">Form Sewa Mobil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    @if (session()->has('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" wire:model.defer="nama" class="form-control">
                        @error('nama')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ponsel</label>
                        <input type="text" wire:model.defer="ponsel" class="form-control">
                        @error('ponsel')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea wire:model.defer="alamat" class="form-control"></textarea>
                        @error('alamat')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pesan</label>
                        <input type="date" wire:model="tgl_pesan" class="form-control">
                        @error('tgl_pesan')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lama (hari)</label>
                        <input type="number" min="1" wire:model="lama" class="form-control">
                        @error('lama')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga per hari</label>
                        <input type="text" wire:model="harga" readonly class="form-control">
                    </div>
                    <input type="text" class="form-control" value="Rp {{ number_format($total ?? 0) }}" readonly>



                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('show-sewa-modal', function() {
            var modal = new bootstrap.Modal(document.getElementById('sewaModal'));
            modal.show();
        });
        document.addEventListener('hide-sewa-modal', function() {
            var modalEl = document.getElementById('sewaModal');
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
        });
    </script>
</div>
