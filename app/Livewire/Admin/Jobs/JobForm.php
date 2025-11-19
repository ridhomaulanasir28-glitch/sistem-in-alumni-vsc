<?php

namespace App\Livewire\Admin\Jobs;

use App\Models\Job;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class JobForm extends Component
{
    public $jobId;
    public $title;
    public $company_name;
    public $description;
    public $location;
    public $employment_type; // Full-time, Part-time, Internship
    public $salary_range;
    public $application_deadline;
    public $how_to_apply_url;

    protected $rules = [
        'title' => ['required', 'string', 'max:255'],
        'company_name' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'location' => ['nullable', 'string', 'max:255'],
        'employment_type' => ['nullable', 'string', Rule::in(['Full-time', 'Part-time', 'Internship', 'Contract', 'Temporary'])],
        'salary_range' => ['nullable', 'string', 'max:255'],
        'application_deadline' => ['nullable', 'date'],
        'how_to_apply_url' => ['nullable', 'url', 'max:255'],
    ];

    public function mount($jobId = null)
    {
        $this->jobId = $jobId;
        if ($this->jobId) {
            $job = Job::find($this->jobId);
            $this->title = $job->title;
            $this->company_name = $job->company_name;
            $this->description = $job->description;
            $this->location = $job->location;
            $this->employment_type = $job->employment_type;
            $this->salary_range = $job->salary_range;
            $this->application_deadline = $job->application_deadline;
            $this->how_to_apply_url = $job->how_to_apply_url;
        }
    }

    public function render()
    {
        return view('livewire.admin.jobs.job-form');
    }

    public function saveJob()
    {
        $this->validate();

        if ($this->jobId) {
            $job = Job::find($this->jobId);
            $job->update([
                'title' => $this->title,
                'company_name' => $this->company_name,
                'description' => $this->description,
                'location' => $this->location,
                'employment_type' => $this->employment_type,
                'salary_range' => $this->salary_range,
                'application_deadline' => $this->application_deadline,
                'how_to_apply_url' => $this->how_to_apply_url,
                // posted_by_user_id tidak diupdate karena itu admin yang membuatnya
            ]);
        } else {
            Job::create([
                'posted_by_user_id' => Auth::id(), // Admin yang sedang login
                'title' => $this->title,
                'company_name' => $this->company_name,
                'description' => $this->description,
                'location' => $this->location,
                'employment_type' => $this->employment_type,
                'salary_range' => $this->salary_range,
                'application_deadline' => $this->application_deadline,
                'how_to_apply_url' => $this->how_to_apply_url,
            ]);
        }

        $this->dispatch('jobSaved'); // Emit event untuk refresh daftar
        $this->resetForm(); // Reset form setelah disimpan
    }

    public function cancel()
    {
        $this->dispatch('closeJobForm'); // Emit event untuk menutup form
        $this->resetForm();
        $this->resetValidation();
    }

    private function resetForm()
    {
        $this->jobId = null;
        $this->title = '';
        $this->company_name = '';
        $this->description = '';
        $this->location = '';
        $this->employment_type = '';
        $this->salary_range = '';
        $this->application_deadline = '';
        $this->how_to_apply_url = '';
    }
}