<?php

namespace App\Livewire\Admin\Majors;

use App\Models\Major;
use Livewire\Component;
use Livewire\WithPagination;

class MajorList extends Component
{
    use WithPagination;

    public $search = '';
    public $showMajorForm = false;
    public $editingMajorId = null;

    protected $listeners = ['majorSaved' => 'refreshMajors', 'closeMajorForm'];

    public function render()
    {
        $majors = Major::where('name', 'like', '%' . $this->search . '%')
                        ->latest()
                        ->paginate(10);

        return view('livewire.admin.majors.major-list', [
            'majors' => $majors,
        ]);
    }

    public function newMajor()
    {
        $this->editingMajorId = null;
        $this->showMajorForm = true;
    }

    public function editMajor($majorId)
    {
        $this->editingMajorId = $majorId;
        $this->showMajorForm = true;
    }

    public function deleteMajor($majorId)
    {
        Major::destroy($majorId);
        session()->flash('message', 'Major successfully deleted.');
        $this->resetPage(); // Reset pagination after delete
    }

    public function refreshMajors()
    {
        $this->showMajorForm = false;
        $this->editingMajorId = null;
        session()->flash('message', 'Major successfully saved.');
    }

    public function closeMajorForm()
    {
        $this->showMajorForm = false;
        $this->editingMajorId = null;
    }
}