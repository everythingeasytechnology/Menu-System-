@extends('admin.layout')

@section('title', 'Business Types')
@section('eyebrow', 'Registration Setup')
@section('page-title', 'Business Types')
@section('page-subtitle', 'Manage the options shown on registration and in the mobile app.')

@section('content')
    @include('admin.partials.alerts')

    <section x-data="businessTypeManager()" @keydown.escape.window="closeModal()" class="rounded-lg border border-border bg-card shadow-sm">
        <div class="flex flex-col gap-3 border-b border-border p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <button type="button" @click="openCreate()" class="inline-flex h-9 items-center justify-center gap-2 rounded-lg bg-orange px-4 text-xs font-black text-white shadow-lg shadow-orange/20 transition hover:bg-orange/95">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14" stroke-linecap="round" /></svg>
                    Add New
                </button>
                <div><h2 class="text-sm font-black text-ink">Available Types</h2><p class="text-[11px] font-semibold text-muted">{{ $businessTypes->count() }} business types</p></div>
            </div>
            <p class="text-xs font-semibold text-muted">Inactive types are hidden from registration and the mobile API.</p>
        </div>

        <div class="hidden overflow-x-auto md:block">
            <table class="w-full text-left">
                <thead class="border-b border-border bg-card-tint">
                    <tr class="text-[10px] font-black uppercase tracking-wider text-muted">
                        <th class="w-20 px-4 py-3">Icon</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Slug</th>
                        <th class="w-24 px-4 py-3 text-center">Order</th><th class="w-28 px-4 py-3">Status</th><th class="w-40 px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($businessTypes as $type)
                        <tr class="transition hover:bg-card-tint/60">
                            <td class="px-4 py-3"><span class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-border bg-card-tint text-lg">{{ $type->icon }}</span></td>
                            <td class="px-4 py-3 text-sm font-black text-ink">{{ $type->name }}</td>
                            <td class="px-4 py-3"><code class="rounded bg-card-tint px-2 py-1 text-xs font-bold text-muted">{{ $type->slug }}</code></td>
                            <td class="px-4 py-3 text-center text-xs font-black text-ink">{{ $type->sort_order }}</td>
                            <td class="px-4 py-3"><span @class(['inline-flex rounded-full px-2.5 py-1 text-[10px] font-black uppercase tracking-wider', 'bg-success/10 text-success' => $type->is_active, 'bg-slate-100 text-muted' => ! $type->is_active])>{{ $type->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="openEdit(@js(['id' => $type->id, 'name' => $type->name, 'slug' => $type->slug, 'icon' => $type->icon, 'sort_order' => $type->sort_order, 'is_active' => $type->is_active]))" class="inline-flex h-8 items-center rounded-lg bg-navy px-3 text-[10px] font-black uppercase tracking-wider text-white">Edit</button>
                                    <form method="POST" action="{{ route('admin.business-types.destroy', $type) }}" onsubmit="return confirm('Delete this business type?')">@csrf @method('DELETE')<button type="submit" class="inline-flex h-8 items-center rounded-lg border border-danger/20 bg-danger/10 px-3 text-[10px] font-black uppercase tracking-wider text-danger">Delete</button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-12 text-center text-sm font-bold text-muted">No business types found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="divide-y divide-border md:hidden">
            @forelse($businessTypes as $type)
                <article class="flex items-center gap-3 p-3">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-border bg-card-tint text-xl">{{ $type->icon }}</span>
                    <div class="min-w-0 flex-1"><div class="flex items-center gap-2"><h3 class="truncate text-sm font-black text-ink">{{ $type->name }}</h3><span @class(['h-2 w-2 shrink-0 rounded-full', 'bg-success' => $type->is_active, 'bg-slate-300' => ! $type->is_active])></span></div><p class="truncate text-[11px] font-bold text-muted">{{ $type->slug }} · Order {{ $type->sort_order }}</p></div>
                    <button type="button" @click="openEdit(@js(['id' => $type->id, 'name' => $type->name, 'slug' => $type->slug, 'icon' => $type->icon, 'sort_order' => $type->sort_order, 'is_active' => $type->is_active]))" class="h-8 rounded-lg bg-navy px-3 text-[10px] font-black uppercase tracking-wider text-white">Edit</button>
                </article>
            @empty
                <div class="p-10 text-center text-sm font-bold text-muted">No business types found.</div>
            @endforelse
        </div>

        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" role="dialog" aria-modal="true" :aria-label="modalTitle">
            <div class="absolute inset-0 bg-navy/70 backdrop-blur-sm" @click="closeModal()"></div>
            <div x-show="modalOpen" x-transition.scale.origin.center class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-border bg-card shadow-2xl">
                <div class="flex items-center justify-between border-b border-border px-5 py-4">
                    <div><p class="text-[10px] font-black uppercase tracking-wider text-orange" x-text="mode === 'create' ? 'New Option' : 'Update Option'"></p><h2 class="mt-0.5 text-lg font-black text-ink" x-text="modalTitle"></h2></div>
                    <button type="button" @click="closeModal()" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border text-xl text-muted transition hover:text-ink" aria-label="Close modal">&times;</button>
                </div>
                <form method="POST" :action="formAction" class="p-5">
                    @csrf
                    <template x-if="mode === 'edit'"><input type="hidden" name="_method" value="PUT"></template>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block sm:col-span-2"><span class="text-[10px] font-black uppercase tracking-wider text-muted">Name</span><input name="name" x-model="form.name" required placeholder="Food Truck" class="mt-1 h-10 w-full rounded-lg border border-border bg-card-tint px-3 text-sm font-bold text-ink outline-none focus:border-orange"></label>
                        <label class="block"><span class="text-[10px] font-black uppercase tracking-wider text-muted">Slug</span><input name="slug" x-model="form.slug" required placeholder="food-truck" class="mt-1 h-10 w-full rounded-lg border border-border bg-card-tint px-3 text-sm font-bold text-ink outline-none focus:border-orange"></label>
                        <label class="block"><span class="text-[10px] font-black uppercase tracking-wider text-muted">Icon</span><input name="icon" x-model="form.icon" required placeholder="🚚" class="mt-1 h-10 w-full rounded-lg border border-border bg-card-tint px-3 text-sm font-bold text-ink outline-none focus:border-orange"></label>
                        <label class="block"><span class="text-[10px] font-black uppercase tracking-wider text-muted">Display Order</span><input type="number" name="sort_order" x-model="form.sort_order" min="0" max="65535" required class="mt-1 h-10 w-full rounded-lg border border-border bg-card-tint px-3 text-sm font-bold text-ink outline-none focus:border-orange"></label>
                        <label class="block"><span class="text-[10px] font-black uppercase tracking-wider text-muted">Status</span><select name="is_active" x-model="form.is_active" class="mt-1 h-10 w-full rounded-lg border border-border bg-card-tint px-3 text-sm font-bold text-ink outline-none focus:border-orange"><option value="1">Active</option><option value="0">Inactive</option></select></label>
                    </div>
                    <div class="mt-5 flex justify-end gap-2 border-t border-border pt-4">
                        <button type="button" @click="closeModal()" class="h-9 rounded-lg border border-border px-4 text-xs font-black text-muted">Cancel</button>
                        <button type="submit" class="h-9 rounded-lg bg-orange px-5 text-xs font-black text-white shadow-lg shadow-orange/20" x-text="mode === 'create' ? 'Add Type' : 'Save Changes'"></button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        function businessTypeManager() {
            return {
                modalOpen: false,
                mode: 'create',
                form: { id: null, name: '', slug: '', icon: '', sort_order: 0, is_active: '1' },
                storeUrl: @js(route('admin.business-types.store')),
                updateUrlTemplate: @js(route('admin.business-types.update', ['business_type' => '__ID__'])),
                get modalTitle() { return this.mode === 'create' ? 'Add Business Type' : 'Edit Business Type'; },
                get formAction() { return this.mode === 'create' ? this.storeUrl : this.updateUrlTemplate.replace('__ID__', this.form.id); },
                openCreate() { this.mode = 'create'; this.form = { id: null, name: '', slug: '', icon: '', sort_order: 0, is_active: '1' }; this.modalOpen = true; document.body.classList.add('overflow-hidden'); },
                openEdit(type) { this.mode = 'edit'; this.form = { ...type, is_active: type.is_active ? '1' : '0' }; this.modalOpen = true; document.body.classList.add('overflow-hidden'); },
                closeModal() { this.modalOpen = false; document.body.classList.remove('overflow-hidden'); },
            };
        }
    </script>
@endsection
