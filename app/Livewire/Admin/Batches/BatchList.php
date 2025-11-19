<?php

namespace App\Livewire\Admin\Batches;

use App\Models\Batch;
use Livewire\Component;
use Livewire\WithPagination;

class BatchList extends Component
{
    use WithPagination;

    public $search = '';
    public $showBatchForm = false;
    public $editingBatchId = null;

    // Listeners disesuaikan: 'batchSaved' dan 'closeBatchForm'
    protected $listeners = ['batchSaved' => 'refreshBatches', 'closeBatchForm'];

    public function render()
    {
        // Mengambil data Batch, pastikan tabel di database memiliki kolom 'name'
        $batches = Batch::where('name', 'like', '%' . $this->search . '%')
                        ->latest()
                        ->paginate(10);

        return view('livewire.admin.batches.batch-list', [
            'batches' => $batches,
        ]);
    }

    public function newBatch()
    {
        $this->editingBatchId = null;
        $this->showBatchForm = true;
    }

    public function editBatch($batchId)
    {
        $this->editingBatchId = $batchId;
        $this->showBatchForm = true;
    }

    public function deleteBatch($batchId)
    {
        Batch::destroy($batchId);
        session()->flash('message', 'Batch successfully deleted.');
        $this->resetPage(); // Reset pagination after delete
    }

    public function refreshBatches()
    {
        $this->showBatchForm = false;
        $this->editingBatchId = null;
        session()->flash('message', 'Batch successfully saved.');
    }

    public function closeBatchForm()
    {
        $this->showBatchForm = false;
        $this->editingBatchId = null;
    }
}