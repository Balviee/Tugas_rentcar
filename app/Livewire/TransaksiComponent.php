<?php

namespace App\Livewire;

use App\Models\Mobil;
use App\Models\Transaksi;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class TransaksiComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $addPage, $lihatPage = false;
    public $nama, $ponsel, $alamat, $lama, $tgl_pesan, $mobil_id, $harga, $total;
    public function mount()
    {
        // If the page is loaded with query params, open the booking form prefilled
        if (request()->has('mobil_id')) {
            $id = request()->query('mobil_id');
            $harga = request()->query('harga', 0);
            $this->create($id, $harga);
        }
    }

    public function render()
    {
        $data['mobil'] = Mobil::paginate(5);
        return view('livewire.transaksi-component', $data);
    }

    public function create($id, $harga)
    {
        $this->mobil_id = $id;
        $this->harga = $harga;
        $this->addPage = true;
    }
    public function hitung()
    {
        $lama = $this->lama;
        $harga = $this->harga;
        $this->total = $lama * $harga;
    }
    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'ponsel' => 'required',
            'alamat' => 'required',
            'lama' => 'required',
            'tgl_pesan' => 'required'
        ], [
            'nama.required' => 'Nama Tidak Boleh Kosong!',
            'ponsel.required' => 'Nomor Ponsel Tidak Boleh Kosong!',
            'alamat.required' => 'Alamat Tidak Boleh Kosong!',
            'lama.required' => 'Lama Pesan Tidak Boleh Kosong!',
            'tgl_pesan.required' => 'Tanggal Pesan Tidak Boleh Kosong!'
        ]);
        $cari = Transaksi::where('mobil_id', $this->mobil_id)
            ->where('tgl_pesan', $this->tgl_pesan)
            ->where('status', '!=', 'SELESAI')->count();


        if ($cari == 1) {
            session()->flash('error', 'Mobil Udah Di Sewo Uwong');
        } else {
            Transaksi::create([
                'user_id' => auth()->user()->id,
                'mobil_id' => $this->mobil_id,
                'nama' => $this->nama,
                'ponsel' => $this->ponsel,
                'alamat' => $this->alamat,
                'lama' => $this->lama,
                'tgl_pesan' => $this->tgl_pesan,
                'total' => $this->total,
                'status' => 'WAIT'
            ]);
            session()->flash('success', 'Transaksi Berhasil diSimpan!');
        }
        $this->dispatch('lihat-transaksi');
        $this->reset();
    }
    public function lihat()
    {
        $data['transaksi'] = Transaksi::paginate(10);
    }
}
