<?php
use Livewire\Volt\Component;
use App\Models\Product;
use App\Models\Commentar;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public $commentTexts = [];

    public function with() {
        return [
            'products' => Product::with(['commentars.user'])->latest()->get()
        ];
    }

    public function postComment($productId) {
        if (empty($this->commentTexts[$productId])) {
            return;
        }

        Commentar::create([
            'product_id' => $productId,
            'user_id'    => Auth::id(),
            'comment'    => $this->commentTexts[$productId],
        ]);

        $this->commentTexts[$productId] = '';
        
        session()->flash("status-$productId", "Komentar terkirim! ✅");
    }
}; ?>

<div>
    <flux:heading size="xl" class="mb-1">Katalog Produk</flux:heading>
    <flux:subheading class="mb-8">Jelajahi koleksi produk kami dan tinggalkan komentar.</flux:subheading>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
            <flux:card class="flex flex-col p-0! overflow-hidden">
                <div class="relative h-56">
                    <img src="{{ asset('storage/' . $product->image_url) }}" 
                         class="w-full h-full object-cover" 
                         alt="{{ $product->name }}">
                    <flux:badge color="blue" class="absolute top-3 right-3 shadow">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </flux:badge>
                </div>

                <div class="p-5 flex-1 flex flex-col">
                    <flux:heading size="lg" class="mb-4">{{ $product->name }}</flux:heading>

                    <flux:separator />

                    <div class="mt-4 flex-1">
                        <flux:subheading size="sm" class="mb-3 uppercase tracking-wider">Komentar</flux:subheading>

                        <div class="space-y-2 mb-4 max-h-48 overflow-y-auto pr-1">
                            @forelse($product->commentars as $comment)
                                <div class="bg-zinc-50 dark:bg-zinc-700/50 p-3 rounded-lg text-sm">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $comment->user->name }}</span>
                                        <span class="text-[10px] text-zinc-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-zinc-700 dark:text-zinc-300 leading-relaxed">{{ $comment->comment }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-zinc-400 italic">Belum ada komentar.</p>
                            @endforelse
                        </div>

                        @if(session()->has("status-{$product->id}"))
                            <div class="text-xs text-green-600 mb-2">{{ session("status-{$product->id}") }}</div>
                        @endif
                    </div>

                    <div class="flex gap-2 items-center mt-auto pt-2">
                        <flux:input size="sm" wire:model="commentTexts.{{ $product->id }}" 
                                   placeholder="Tulis pendapatmu..."
                                    wire:keydown.enter="postComment({{ $product->id }})" />
                        <flux:button size="sm" variant="primary" icon="paper-airplane" 
                                     wire:click="postComment({{ $product->id }})" />
                    </div>
                </div>
            </flux:card>
        @endforeach
    </div>
</div>