<?php

namespace App\Livewire\Admin\Batches;

use App\Models\Batch;
use Livewire\Component;
use Illuminate\Validation\Rule;

class BatchForm extends Component
{
    public $batchId;
    public $name;
    public $description;

    // Validasi awal
    protected $rules = [
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
    ];

    public function mount($batchId = null)
    {
        $this->batchId = $batchId;
        if ($this->batchId) {
            $batch = Batch::find($this->batchId);
            $this->name = $batch->name;
            $this->description = $batch->description;
        }
    }

    public function render()
    {
        return view('livewire.admin.batches.batch-form');
    }

    public function saveBatch()
    {
        // Update rules agar unik di tabel 'batches', kecuali ID yang sedang diedit
        $this->rules['name'] = ['required', 'string', 'max:255', Rule::unique('batches')->ignore($this->batchId)];
        $this->validate();

        if ($this->batchId) {
            $batch = Batch::find($this->batchId);
            $batch->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
        } else {
            Batch::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
        }

        // Dispatch event bahwa penyimpanan berhasil
        $this->dispatch('batchSaved');
        $this->reset(['name', 'description', 'batchId']);
    }

    public function cancel()
    {
        $this->dispatch('closeBatchForm');
        $this->reset(['name', 'description', 'batchId']);
        $this->resetValidation();
    }
}