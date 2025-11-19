<?php

namespace App\Livewire\Admin\Alumni;

use App\Models\Alumni;
use App\Models\User;
use App\Models\Major;
use App\Models\Batch;
use Livewire\Component;
use Livewire\WithFileUploads; // Untuk upload gambar
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AlumniForm extends Component
{
    use WithFileUploads;

    public $alumniId;

    // User properties
    public $name; // Username
    public $email;
    public $password;
    public $password_confirmation;

    // Alumni properties
    public $nim;
    public $full_name;
    public $phone_number;
    public $address;
    public $graduation_year;
    public $major_id;
    public $batch_id;
    public $profile_picture; // Untuk file upload
    public $current_profile_picture_url; // Untuk menampilkan gambar yang sudah ada
    public $current_job;
    public $company_name;
    public $linkedin_url;

    public $majors;
    public $batches;

    protected function rules()
    {
        return [
            // User rules
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->alumniId ? Alumni::find($this->alumniId)->user_id : null)],
            'password' => [Rule::requiredIf(!$this->alumniId), 'nullable', 'string', 'min:8', 'confirmed'],

            // Alumni rules
            'nim' => ['required', 'string', 'max:255', Rule::unique('alumnis')->ignore($this->alumniId)],
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'graduation_year' => ['required', 'string', 'digits:4'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'profile_picture' => ['nullable', 'image', 'max:2048'], // Max 2MB
            'current_job' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    public function mount($alumniId = null)
    {
        $this->alumniId = $alumniId;
        $this->majors = Major::all();
        $this->batches = Batch::all();

        if ($this->alumniId) {
            $alumni = Alumni::with('user')->findOrFail($this->alumniId);
            $this->name = $alumni->user->name;
            $this->email = $alumni->user->email;
            // Password tidak dimuat untuk keamanan, harus diisi ulang jika ingin diubah

            $this->nim = $alumni->nim;
            $this->full_name = $alumni->full_name;
            $this->phone_number = $alumni->phone_number;
            $this->address = $alumni->address;
            $this->graduation_year = $alumni->graduation_year;
            $this->major_id = $alumni->major_id;
            $this->batch_id = $alumni->batch_id;
            $this->current_profile_picture_url = $alumni->profile_picture_url ? Storage::url($alumni->profile_picture_url) : null;
            $this->current_job = $alumni->current_job;
            $this->company_name = $alumni->company_name;
            $this->linkedin_url = $alumni->linkedin_url;
        }
    }

    public function render()
    {
        return view('livewire.admin.alumni.alumni-form', [
            'majors' => $this->majors,
            'batches' => $this->batches,
        ]);
    }

    public function saveAlumni()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            if ($this->alumniId) {
                $alumni = Alumni::findOrFail($this->alumniId);
                $user = $alumni->user;

                // Update User
                $user->update([
                    'name' => $this->name,
                    'email' => $this->email,
                ]);
                if ($this->password) {
                    $user->update(['password' => Hash::make($this->password)]);
                }

                // Update Alumni
                $alumni->update([
                    'nim' => $this->nim,
                    'full_name' => $this->full_name,
                    'phone_number' => $this->phone_number,
                    'address' => $this->address,
                    'graduation_year' => $this->graduation_year,
                    'major_id' => $this->major_id,
                    'batch_id' => $this->batch_id,
                    'current_job' => $this->current_job,
                    'company_name' => $this->company_name,
                    'linkedin_url' => $this->linkedin_url,
                ]);

                // Handle profile picture upload
                if ($this->profile_picture) {
                    // Delete old picture if exists
                    if ($alumni->profile_picture_url && Storage::disk('public')->exists($alumni->profile_picture_url)) {
                        Storage::disk('public')->delete($alumni->profile_picture_url);
                    }
                    $path = $this->profile_picture->store('profile-pictures/alumni', 'public');
                    $alumni->update(['profile_picture_url' => $path]);
                }

            } else {
                // Create new User
                $user = User::create([
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => Hash::make($this->password),
                    'user_type' => 'alumni',
                ]);

                // Create new Alumni
                $alumni = Alumni::create([
                    'user_id' => $user->id,
                    'nim' => $this->nim,
                    'full_name' => $this->full_name,
                    'phone_number' => $this->phone_number,
                    'address' => $this->address,
                    'graduation_year' => $this->graduation_year,
                    'major_id' => $this->major_id,
                    'batch_id' => $this->batch_id,
                    'current_job' => $this->current_job,
                    'company_name' => $this->company_name,
                    'linkedin_url' => $this->linkedin_url,
                ]);

                // Handle profile picture upload
                if ($this->profile_picture) {
                    $path = $this->profile_picture->store('profile-pictures/alumni', 'public');
                    $alumni->update(['profile_picture_url' => $path]);
                }
            }

            DB::commit();
            $this->dispatch('alumniSaved');
            $this->resetForm();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function cancel()
    {
        $this->dispatch('closeAlumniForm');
        $this->resetForm();
        $this->resetValidation();
    }

    protected function resetForm()
    {
        $this->reset([
            'alumniId', 'name', 'email', 'password', 'password_confirmation',
            'nim', 'full_name', 'phone_number', 'address', 'graduation_year',
            'major_id', 'batch_id', 'profile_picture', 'current_profile_picture_url',
            'current_job', 'company_name', 'linkedin_url',
        ]);
    }
}