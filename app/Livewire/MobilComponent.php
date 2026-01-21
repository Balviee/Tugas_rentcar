<?php

namespace App\Livewire;

use App\Models\Mobil;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class MobilComponent extends Component
{
    use  WithPagination, WithoutUrlPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';
    public $addPage, $editPage = false;
    public $nopolisi, $merk, $jenis, $kapasitas, $harga, $foto, $id;
    public $search = '';
    public function render()
    {
        $data['mobil'] = Mobil::where('nopolisi', 'like', '%' . $this->search . '%')
            ->orWhere('merk', 'like', '%' . $this->search . '%')
            ->orWhere('jenis', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.mobil-component', $data);
    }

    public function create()
    {
        $this->addPage = true;
    }
    public function store()
    {
        $this->validate([
            'nopolisi' => 'required',
            'merk' => 'required',
            'jenis' => 'required',
            'harga' => 'required',
            'foto' => 'required|image',
        ], [
            'nopolisi.required' => 'Nomor Polisi Tidak Boleh Kosong!',
            'merk.required' => 'Merk Mobil Tidak Boleh Kosong!',
            'jenis.required' => 'Jenis Mobil Tidak Boleh Kosong!',
            'harga.required' => 'Harga Tidak boleh Kosong',
            'foto.required' => 'Foto Tidak Boleh Kosong!',
            'foto.image' => 'Foto dalam Format Image'
        ]);
        $this->foto->storeAs('mobil', $this->foto->hashName(), 'public');
        Mobil::create([
            'user_id' => auth()->user()->id,
            'nopolisi' => $this->nopolisi,
            'merk' => $this->merk,
            'jenis' => $this->jenis,
            'harga' => $this->harga,
            'foto' => $this->foto->hashName()
        ]);
        session()->flash('success', 'Berhasil Simpan Data!');
        $this->reset();
    }
    public function edit($id)
    {
        $this->editPage = true;
        $this->id = $id;
        $mobil = Mobil::find($id);
        $this->nopolisi = $mobil->nopolisi;
        $this->merk = $mobil->merk;
        $this->jenis = $mobil->jenis;
        $this->harga = $mobil->harga;
    }
    public function update()
    {
        $mobil = Mobil::find($this->id);
        if (empty($this->foto)) {
            $mobil->update([
                'user_id' => auth()->user()->id,
                'nopolisi' => $this->nopolisi,
                'merk' => $this->merk,
                'jenis' => $this->jenis,
                'harga' => $this->harga,
            ]);
        } else {
            Storage::disk('public')->delete('mobil/' . $mobil->foto);
            $this->foto->storeAs('mobil', $this->foto->hashName(), 'public');
            $mobil->update([
                'user_id' => auth()->user()->id,
                'nopolisi' => $this->nopolisi,
                'merk' => $this->merk,
                'jenis' => $this->jenis,
                'harga' => $this->harga,
                'foto' => $this->foto->hashName(),
            ]);
        }
        session()->flash('success', 'Data Berhasil diUbah!');
        $this->reset();
    }
    public function destroy($id)
    {
        $mobil = Mobil::find($id);
        if ($mobil) {
            Storage::disk('public')->delete('mobil/' . $mobil->foto);
            $mobil->delete();
            session()->flash('success', 'Data Berhasil diHapus!');
        }
        $this->reset();
    }
    public function cari()
    {
        $this->resetPage();
    }
}
