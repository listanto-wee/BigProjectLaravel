@php($isEdit = isset($customer))

<div class="space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kode Pelanggan *</label>
            <input type="text"
                   name="customer_code"
                   value="{{ old('customer_code', $customer->customer_code ?? ($nextCode ?? '')) }}"
                   required
                   class="w-full rounded-lg border-slate-300 text-sm">
            @error('customer_code')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Hubungkan Akun Customer (Opsional)</label>
            <select name="user_id" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">-- Tidak dihubungkan / Pelanggan Langsung --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        @selected(old('user_id', $customer->user_id ?? '') == $user->id)>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $customer->name ?? '') }}"
                   required
                   class="w-full rounded-lg border-slate-300 text-sm">
            @error('name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Identitas (NIK / KTP / KTM) *</label>
            <input type="text"
                   name="identity_number"
                   value="{{ old('identity_number', $customer->identity_number ?? '') }}"
                   required
                   class="w-full rounded-lg border-slate-300 text-sm">
            @error('identity_number')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon / WA *</label>
            <input type="text"
                   name="phone"
                   value="{{ old('phone', $customer->phone ?? '') }}"
                   required
                   class="w-full rounded-lg border-slate-300 text-sm">
            @error('phone')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email', $customer->email ?? '') }}"
                   class="w-full rounded-lg border-slate-300 text-sm">
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap *</label>
        <textarea name="address"
                  rows="3"
                  required
                  class="w-full rounded-lg border-slate-300 text-sm">{{ old('address', $customer->address ?? '') }}</textarea>
        @error('address')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit"
            class="px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pelanggan' }}
    </button>
    <a href="{{ route('customers.index') }}"
       class="px-4 py-2 bg-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-300">
        Batal
    </a>
</div>