<?php

namespace App\Livewire\Admin\Jobs;

use App\Models\Job;
use Livewire\Component;
use Livewire\WithPagination;

class JobList extends Component
{
    use WithPagination;

    public $search = '';
    public $showJobForm = false;
    public $editingJobId = null;

    protected $listeners = ['jobSaved' => 'refreshJobs', 'closeJobForm']; // Pastikan nama event sesuai

    public function render()
    {
        $jobs = Job::where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('company_name', 'like', '%' . $this->search . '%')
                    ->latest()
                    ->paginate(10);

        return view('livewire.admin.jobs.job-list', [
            'jobs' => $jobs,
        ]);
    }

    public function newJob()
    {
        $this->editingJobId = null;
        $this->showJobForm = true;
    }

    public function editJob($jobId)
    {
        $this->editingJobId = $jobId;
        $this->showJobForm = true;
    }

    public function deleteJob($jobId)
    {
        Job::destroy($jobId);
        session()->flash('message', 'Lowongan kerja berhasil dihapus.');
        $this->resetPage(); // Reset pagination setelah delete
    }

    public function refreshJobs()
    {
        $this->showJobForm = false;
        $this->editingJobId = null;
        session()->flash('message', 'Lowongan kerja berhasil disimpan.');
        $this->resetPage(); // Kembali ke halaman pertama setelah simpan
    }

    public function closeJobForm()
    {
        $this->showJobForm = false;
        $this->editingJobId = null;
    }
}