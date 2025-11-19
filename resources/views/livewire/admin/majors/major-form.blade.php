<x-form-card>
    <x-slot name="title">{{ $majorId ? 'Edit Jurusan' : 'Tambah Jurusan Baru' }}</x-slot>

    <form wire:submit.prevent="saveMajor">
        <div class="mb-4">
            <x-input-label for="name" :value="__('Nama Jurusan')" />
            <x-text-input id="name" type="text" class="mt-1 block w-full" wire:model="name" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="description" :value="__('Deskripsi')" />
            <x-textarea id="description" class="mt-1 block w-full" wire:model="description" autocomplete="description"></x-textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-secondary-button wire:click="cancel" type="button" class="mr-2">Batal</x-secondary-button>
            <x-primary-button>{{ $majorId ? 'Update Jurusan' : 'Simpan Jurusan' }}</x-primary-button>
        </div>
    </form>
</x-form-card>