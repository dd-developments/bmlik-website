<div class="bg-white rounded-2xl p-6 space-y-6 shadow-md ring-1 ring-neutral-200">
    <form wire:submit.prevent="submit" class="space-y-6">

        {{-- Rij 1: datum --}}
        <div>
            {{ $this->form->getComponent('date') }}
        </div>

        {{-- Rij 2: start + einde naast elkaar --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            {{ $this->form->getComponent('start_time') }}
            {{ $this->form->getComponent('end_time') }}
        </div>

        {{-- Rij 3: naam (volle breedte) --}}
        <div>
            {{ $this->form->getComponent('name') }}
        </div>

        {{-- Rij 4: telefoon + e-mail naast elkaar --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            {{ $this->form->getComponent('phone') }}
            {{ $this->form->getComponent('email') }}
        </div>

        {{-- Rij 5: opmerkingen --}}
        <div class="w-full">
            <label class="block text-sm font-medium text-neutral-700 mb-1">Opmerkingen</label>

            @php
                $message = data_get($data, 'message');
                $message = is_string($message) ? $message : '';
            @endphp
            <input id="message-input" type="hidden" wire:model.defer="data.message" value="{{ $message }}">
            <trix-editor
                input="message-input"
                class="trix-content w-full rounded-xl ring-1 ring-neutral-300 focus:ring-2 focus:ring-neutral-800 bg-white"
                placeholder="Beschrijf je activiteit, gewenste uren, technische noden…"
                x-on:trix-file-accept.prevent
            ></trix-editor>

            @error('data.message')
            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="px-6 pb-6 flex items-center justify-end gap-3">
            <button type="button" class="px-4 py-2 rounded-xl border border-neutral-300 hover:bg-neutral-50"
                    x-on:click="$root.closest('dialog')?.close()">
                Annuleren
            </button>
            <button type="submit" class="px-4 py-2 rounded-2xl bg-neutral-900 text-white hover:bg-neutral-800">
                Verstuur aanvraag
            </button>
        </div>
    </form>
</div>

