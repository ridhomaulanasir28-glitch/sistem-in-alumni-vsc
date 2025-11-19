<x-form-card>
    <x-slot name="title">{{ $alumniId ? 'Edit Data Alumni' : 'Tambah Alumni Baru' }}</x-slot>

    <form wire:submit.prevent="saveAlumni">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Informasi Akun Pengguna</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <x-input-label for="name" :value="__('Username (untuk login)')" />
                <x-text-input id="name" type="text" class="mt-1 block w-full" wire:model="name" required autocomplete="username" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" class="mt-1 block w-full" wire:model="email" required autocomplete="email" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" class="mt-1 block w-full" wire:model="password" {{ $alumniId ? '' : 'required' }} autocomplete="new-password" />
                @if ($alumniId)
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                @endif
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                <x-text-input id="password_confirmation" type="password" class="mt-1 block w-full" wire:model="password_confirmation" {{ $alumniId ? '' : 'required' }} autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mt-6 mb-4">Informasi Detail Alumni</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <x-input-label for="nim" :value="__('Nomor Induk Mahasiswa (NIM)')" />
                <x-text-input id="nim" type="text" class="mt-1 block w-full" wire:model="nim" required />
                <x-input-error :messages="$errors->get('nim')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="full_name" :value="__('Nama Lengkap')" />
                <x-text-input id="full_name" type="text" class="mt-1 block w-full" wire:model="full_name" required />
                <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="phone_number" :value="__('Nomor Telepon')" />
                <x-text-input id="phone_number" type="text" class="mt-1 block w-full" wire:model="phone_number" />
                <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="address" :value="__('Alamat')" />
                <x-textarea id="address" class="mt-1 block w-full" wire:model="address"></x-textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="graduation_year" :value="__('Tahun Lulus')" />
                <x-text-input id="graduation_year" type="text" class="mt-1 block w-full" wire:model="graduation_year" required maxlength="4" />
                <x-input-error :messages="$errors->get('graduation_year')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="major_id" :value="__('Jurusan')" />
                <select id="major_id" wire:model="major_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                    <option value="">Pilih Jurusan</option>
                    @foreach ($majors as $major)
                        <option value="{{ $major->id }}">{{ $major->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('major_id')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="batch_id" :value="__('Angkatan')" />
                <select id="batch_id" wire:model="batch_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                    <option value="">Pilih Angkatan</option>
                    @foreach ($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('batch_id')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="current_job" :value="__('Pekerjaan Saat Ini')" />
                <x-text-input id="current_job" type="text" class="mt-1 block w-full" wire:model="current_job" />
                <x-input-error :messages="$errors->get('current_job')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="company_name" :value="__('Nama Perusahaan')" />
                <x-text-input id="company_name" type="text" class="mt-1 block w-full" wire:model="company_name" />
                <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="linkedin_url" :value="__('URL Profil LinkedIn')" />
                <x-text-input id="linkedin_url" type="url" class="mt-1 block w-full" wire:model="linkedin_url" />
                <x-input-error :messages="$errors->get('linkedin_url')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="profile_picture" :value="__('Foto Profil')" />
                @if ($current_profile_picture_url && !$profile_picture)
                    <img src="{{ $current_profile_picture_url }}" alt="Current Profile Picture" class="mt-2 w-24 h-24 object-cover rounded-full">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Gambar saat ini.</span>
                @endif
                <input type="file" id="profile_picture" class="block w-full mt-1 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" wire:model="profile_picture">
                @error('profile_picture') <span class="text-red-500 text-sm mt-2">{{ $message }}</span> @enderror
                <div wire:loading wire:target="profile_picture" class="text-sm text-gray-500 dark:text-gray-400 mt-2">Uploading...</div>
            </div>
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-secondary-button wire:click="cancel" type="button" class="mr-2">Batal</x-secondary-button>
            <x-primary-button>{{ $alumniId ? 'Update Alumni' : 'Simpan Alumni' }}</x-primary-button>
        </div>
    </form>
</x-form-card>