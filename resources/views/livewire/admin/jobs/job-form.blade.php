<x-form-card>
    <x-slot name="title">{{ $jobId ? 'Edit Lowongan Kerja' : 'Tambah Lowongan Kerja Baru' }}</x-slot>

    <form wire:submit.prevent="saveJob">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <x-input-label for="title" :value="__('Judul Pekerjaan')" />
                <x-text-input id="title" type="text" class="mt-1 block w-full" wire:model="title" required autocomplete="off" />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="company_name" :value="__('Nama Perusahaan')" />
                <x-text-input id="company_name" type="text" class="mt-1 block w-full" wire:model="company_name" required autocomplete="off" />
                <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
            </div>
        </div>

        <div class="mb-4">
            <x-input-label for="description" :value="__('Deskripsi Pekerjaan')" />
            <x-textarea id="description" class="mt-1 block w-full" wire:model="description" required rows="5"></x-textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <x-input-label for="location" :value="__('Lokasi')" />
                <x-text-input id="location" type="text" class="mt-1 block w-full" wire:model="location" autocomplete="off" />
                <x-input-error :messages="$errors->get('location')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="employment_type" :value="__('Tipe Pekerjaan')" />
                <select id="employment_type" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" wire:model="employment_type">
                    <option value="">Pilih Tipe</option>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Internship">Internship</option>
                    <option value="Contract">Contract</option>
                    <option value="Temporary">Temporary</option>
                </select>
                <x-input-error :messages="$errors->get('employment_type')" class="mt-2" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <x-input-label for="salary_range" :value="__('Rentang Gaji (Opsional)')" />
                <x-text-input id="salary_range" type="text" class="mt-1 block w-full" wire:model="salary_range" autocomplete="off" />
                <x-input-error :messages="$errors->get('salary_range')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="application_deadline" :value="__('Batas Akhir Aplikasi')" />
                <x-text-input id="application_deadline" type="date" class="mt-1 block w-full" wire:model="application_deadline" autocomplete="off" />
                <x-input-error :messages="$errors->get('application_deadline')" class="mt-2" />
            </div>
        </div>

        <div class="mb-4">
            <x-input-label for="how_to_apply_url" :value="__('URL Cara Melamar (Opsional)')" />
            <x-text-input id="how_to_apply_url" type="url" class="mt-1 block w-full" wire:model="how_to_apply_url" autocomplete="off" placeholder="http://example.com/apply" />
            <x-input-error :messages="$errors->get('how_to_apply_url')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-secondary-button wire:click="cancel" type="button" class="mr-2">Batal</x-secondary-button>
            <x-primary-button>{{ $jobId ? 'Update Lowongan' : 'Simpan Lowongan' }}</x-primary-button>
        </div>
    </form>
</x-form-card>