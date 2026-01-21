<?php

namespace App\Livewire;

use App\Models\Transaksi;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class SewaForm extends Component
{
    public $mobil_id;
    public $harga;
    public $inline = false;
    public $nama, $ponsel, $alamat, $lama, $tgl_pesan, $total;

    protected $listeners = ['open' => 'open'];

    public function mount($mobil_id = null, $harga = null, $inline = false)
    {
        $this->mobil_id = $mobil_id;
        $this->harga = $harga;
        $this->inline = (bool) $inline;
    }

    public function open($mobil_id, $harga)
    {


        $this->mobil_id = $mobil_id;
        $this->harga = $harga;
        $this->dispatch('show-sewa-modal');
    }

    public function updatedLama()
    {
        $this->hitung();
    }

    public function hitung()
    {
        $this->total = ($this->lama ?? 0) * ($this->harga ?? 0);
    }

    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'ponsel' => 'required',
            'alamat' => 'required',
            'lama' => 'required|numeric|min:1',
            'tgl_pesan' => 'required|date'
        ]);

        $cari = Transaksi::where('mobil_id', $this->mobil_id)
            ->where('tgl_pesan', $this->tgl_pesan)
            ->where('status', '!=', 'SELESAI')
            ->count();

        if ($cari >= 1) {
            session()->flash('error', 'Mobil sudah disewa pada tanggal tersebut.');
            return;
        }

        Transaksi::create([
            'user_id' => Auth::id(),
            'mobil_id' => $this->mobil_id,
            'nama' => $this->nama,
            'ponsel' => $this->ponsel,
            'alamat' => $this->alamat,
            'lama' => $this->lama,
            'tgl_pesan' => $this->tgl_pesan,
            'total' => $this->total ?? ($this->lama * $this->harga),
            'status' => 'WAIT'
        ]);

        session()->flash('success', 'Transaksi berhasil disimpan.');
        $this->dispatch('hide-sewa-modal');
        $this->reset(['nama', 'ponsel', 'alamat', 'lama', 'tgl_pesan', 'total']);
    }

    public function render()
    {
        return view('livewire.sewa-form');
    }
}
