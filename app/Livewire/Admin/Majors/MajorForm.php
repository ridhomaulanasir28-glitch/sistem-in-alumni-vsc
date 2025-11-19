<?php

namespace App\Livewire\Admin\Majors;

use App\Models\Major;
use Livewire\Component;
use Illuminate\Validation\Rule;

class MajorForm extends Component
{
    public $majorId;
    public $name;
    public $description;

    protected $rules = [
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
    ];

    public function mount($majorId = null)
    {
        $this->majorId = $majorId;
        if ($this->majorId) {
            $major = Major::find($this->majorId);
            $this->name = $major->name;
            $this->description = $major->description;
        }
    }

    public function render()
    {
        return view('livewire.admin.majors.major-form');
    }

    public function saveMajor()
    {
        $this->rules['name'] = ['required', 'string', 'max:255', Rule::unique('majors')->ignore($this->majorId)];
        $this->validate();

        if ($this->majorId) {
            $major = Major::find($this->majorId);
            $major->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
        } else {
            Major::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
        }

        $this->dispatch('majorSaved');
        $this->reset(['name', 'description', 'majorId']);
    }

    public function cancel()
    {
        $this->dispatch('closeMajorForm');
        $this->reset(['name', 'description', 'majorId']);
        $this->resetValidation();
    }
}