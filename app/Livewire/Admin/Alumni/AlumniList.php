<?php

namespace App\Livewire\Admin\Alumni;

use App\Models\Alumni;
use Livewire\Component;
use Livewire\WithPagination;

class AlumniList extends Component
{
    use WithPagination;

    public $search = '';
    public $majorFilter = '';
    public $batchFilter = '';
    public $showAlumniForm = false;
    public $editingAlumniId = null;

    protected $listeners = ['alumniSaved' => 'refreshAlumniList', 'closeAlumniForm'];

    public function render()
    {
        $alumniQuery = Alumni::with(['user', 'major', 'batch'])
            ->when($this->search, function ($query) {
                $query->where('full_name', 'like', '%' . $this->search . '%')
                      ->orWhere('nim', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function ($q) {
                          $q->where('email', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->majorFilter, function ($query) {
                $query->where('major_id', $this->majorFilter);
            })
            ->when($this->batchFilter, function ($query) {
                $query->where('batch_id', $this->batchFilter);
            })
            ->latest();

        return view('livewire.admin.alumni.alumni-list', [
            'alumni' => $alumniQuery->paginate(10),
            'majors' => \App\Models\Major::all(), // Ambil semua majors untuk filter
            'batches' => \App\Models\Batch::all(), // Ambil semua batches untuk filter
        ]);
    }

    public function newAlumni()
    {
        $this->editingAlumniId = null;
        $this->showAlumniForm = true;
    }

    public function editAlumni($alumniId)
    {
        $this->editingAlumniId = $alumniId;
        $this->showAlumniForm = true;
    }

    public function deleteAlumni($alumniId)
    {
        try {
            $alumni = Alumni::findOrFail($alumniId);
            $alumni->user->delete(); // Ini akan menghapus alumni juga karena onDelete('cascade') pada user_id
            session()->flash('message', 'Alumni berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus alumni: ' . $e->getMessage());
        }
        $this->resetPage();
    }

    public function refreshAlumniList()
    {
        $this->showAlumniForm = false;
        $this->editingAlumniId = null;
        session()->flash('message', 'Data Alumni berhasil disimpan.');
    }

    public function closeAlumniForm()
    {
        $this->showAlumniForm = false;
        $this->editingAlumniId = null;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedMajorFilter()
    {
        $this->resetPage();
    }

    public function updatedBatchFilter()
    {
        $this->resetPage();
    }
}