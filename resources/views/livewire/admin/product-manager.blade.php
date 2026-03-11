<?php
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithFileUploads;

    public $name = '';
    public $price = '';
    public $photo;

    public $editingId = null;
    public $oldPhoto = null;

    public function with() {
        return [
            'products' => Product::latest()->get()
        ];
    }

    public function save() {
        $rules = [
            'name'  => 'required|min:3',
            'price' => 'required|numeric',
            'photo' => $this->editingId ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ];

        $this->validate($rules);

        $data = [
            'name'  => $this->name,
            'price' => $this->price,
        ];

        if ($this->photo) {
            if ($this->oldPhoto) {
                Storage::disk('public')->delete($this->oldPhoto);
            }
            $data['image_url'] = $this->photo->store('products', 'public');
        }

        if ($this->editingId) {
            Product::find($this->editingId)->update($data);
            session()->flash('message', 'Produk berhasil diperbarui! ✨');
        } else {
            Product::create($data);
            session()->flash('message', 'Produk baru berhasil ditambah! 🚀');
        }

        $this->reset(['name', 'price', 'photo', 'editingId', 'oldPhoto']);
    }

    public function edit($id) {
        $product = Product::find($id);
        $this->editingId = $product->id;
        $this->name      = $product->name;
        $this->price     = $product->price;
        $this->oldPhoto  = $product->image_url;
    }

    public function delete($id) {
        $product = Product::find($id);
        Storage::disk('public')->delete($product->image_url);
        $product->delete();
    }

    public function cancel() {
        $this->reset(['name', 'price', 'photo', 'editingId', 'oldPhoto']);
    }
}; ?>

<div>
    <flux:heading size="xl" class="mb-1">Kelola Produk</flux:heading>
    <flux:subheading class="mb-8">Tambah, edit, dan hapus produk di katalog.</flux:subheading>

    <flux:card class="mb-8">
        <flux:heading size="lg" class="mb-4">{{ $editingId ? 'Edit Produk' : 'Tambah Produk Baru' }}</flux:heading>

        @if (session()->has('message'))
            <div class="mb-4 p-3 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg text-sm">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <flux:input label="Nama Produk" wire:model="name" placeholder="Masukkan nama produk" />
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                <flux:input label="Harga (Rp)" type="number" wire:model="price" placeholder="0" />
                @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Foto Produk</label>
                    <input type="file" wire:model="photo" 
                           class="w-full text-sm border border-dashed border-zinc-300 dark:border-zinc-600 p-4 rounded-lg bg-zinc-50 dark:bg-zinc-800">
                    <div wire:loading wire:target="photo" class="text-xs text-blue-500 mt-1">Mengunggah...</div>
                    @error('photo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex flex-col items-center justify-center border border-zinc-200 dark:border-zinc-700 rounded-xl bg-zinc-50 dark:bg-zinc-800 p-4">
                @if ($photo)
                    <img src="{{ $photo->temporaryUrl() }}" class="w-48 h-48 object-cover rounded-lg shadow-md">
                    <p class="text-xs text-zinc-500 mt-2">Preview Foto Baru</p>
                @elseif ($oldPhoto)
                    <img src="{{ asset('storage/' . $oldPhoto) }}" class="w-48 h-48 object-cover rounded-lg">
                    <p class="text-xs text-zinc-500 mt-2">Foto Saat Ini</p>
                @else
                    <div class="text-zinc-400 text-sm">Belum ada foto dipilih</div>
                @endif
            </div>

            <div class="md:col-span-2 flex gap-2">
                <flux:button type="submit" variant="primary">
                    {{ $editingId ? 'Perbarui Produk' : 'Simpan Produk' }}
                </flux:button>
                @if($editingId)
                    <flux:button wire:click="cancel" variant="ghost">Batal</flux:button>
                @endif
            </div>
        </form>
    </flux:card>

    <flux:card class="p-0! overflow-hidden">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Produk</flux:table.column>
                <flux:table.column>Harga</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach($products as $product)
                    <flux:table.row>
                        <flux:table.cell>
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $product->image_url) }}" class="w-10 h-10 rounded object-cover">
                                <span class="font-medium">{{ $product->name }}</span>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-600 dark:text-zinc-400">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex gap-2">
                                <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="edit({{ $product->id }})">Edit</flux:button>
                                <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $product->id }})" wire:confirm="Yakin ingin menghapus ini?" class="text-red-600 hover:text-red-700">Hapus</flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>