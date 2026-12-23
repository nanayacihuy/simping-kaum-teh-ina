{{-- Editor baris produk pesanan (tambah/hapus baris + total otomatis). Harga hanya untuk tampilan; server menghitung ulang dari database. --}}
@php
    $isPublic = ($variant ?? 'public') === 'public';
    $inputClass = $isPublic
        ? 'w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15'
        : 'a-input';
    $initial = collect(old('items', []))->map(fn ($r) => ['product_id' => (string) ($r['product_id'] ?? ''), 'quantity' => (int) ($r['quantity'] ?? 1)])->values();
@endphp
@if ($products->isEmpty())
    <p class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Belum ada produk berharga yang bisa dipesan. {{ $isPublic ? 'Silakan hubungi kami lewat WhatsApp.' : 'Isi harga produk terlebih dahulu di menu Katalog.' }}</p>
@else
    <div data-order-items data-input-class="{{ $inputClass }}"
         data-products='@json($products->map(fn ($p) => ["id" => $p->id, "name" => $p->name, "price" => (float) $p->price])->values())'
         data-initial='@json($initial)'>
        <div data-rows class="space-y-3"></div>
        <button type="button" data-add class="{{ $isPublic ? 'mt-3 rounded-full border border-terra px-5 py-2 text-xs font-semibold text-terra transition hover:bg-terra hover:text-white' : 'a-link mt-3' }}">+ Tambah Varian</button>
        <div class="{{ $isPublic ? 'mt-5 flex items-center justify-between rounded-xl bg-sand/70 px-4 py-3' : 'mt-4 flex items-center justify-between rounded-xl bg-[#F7F5F1] px-4 py-3' }}">
            <span class="text-sm font-semibold">Total Harga</span>
            <span data-total class="text-lg font-bold text-terra">Rp 0</span>
        </div>
    </div>
    <noscript><p class="mt-2 text-xs text-red-700">Aktifkan JavaScript untuk memilih produk.</p></noscript>
    <script>
        (() => {
            document.querySelectorAll('[data-order-items]').forEach((root) => {
                if (root.dataset.ready) return;
                root.dataset.ready = '1';
                const products = JSON.parse(root.dataset.products);
                const initial = JSON.parse(root.dataset.initial);
                const rowsEl = root.querySelector('[data-rows]');
                const totalEl = root.querySelector('[data-total]');
                const inputClass = root.dataset.inputClass;
                const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
                let seq = 0;

                const recalc = () => {
                    let total = 0;
                    const rows = rowsEl.querySelectorAll('[data-row]');
                    rows.forEach((row) => {
                        const p = products.find((x) => String(x.id) === row.querySelector('select').value);
                        const qty = Math.min(999, Math.max(0, parseInt(row.querySelector('input').value, 10) || 0));
                        const sub = p ? p.price * qty : 0;
                        total += sub;
                        row.querySelector('[data-sub]').textContent = rupiah(sub);
                        row.querySelector('[data-remove]').disabled = rows.length === 1;
                    });
                    totalEl.textContent = rupiah(total);
                };

                const addRow = (productId = '', qty = 1) => {
                    const i = seq++;
                    const row = document.createElement('div');
                    row.setAttribute('data-row', '');
                    row.className = 'grid grid-cols-[5.5rem_minmax(0,1fr)_auto] items-center gap-2 sm:grid-cols-[minmax(0,1fr)_6rem_8rem_auto]';

                    const select = document.createElement('select');
                    select.name = `items[${i}][product_id]`;
                    select.required = true;
                    select.className = inputClass + ' col-span-3 min-w-0 sm:col-span-1';
                    select.setAttribute('aria-label', 'Varian produk');
                    const ph = new Option('Pilih varian', '');
                    select.add(ph);
                    products.forEach((p) => select.add(new Option(`${p.name} — ${rupiah(p.price)}`, p.id)));
                    select.value = String(productId);

                    const input = document.createElement('input');
                    input.type = 'number'; input.name = `items[${i}][quantity]`;
                    input.min = 1; input.max = 999; input.required = true; input.value = qty;
                    input.className = inputClass;
                    input.setAttribute('aria-label', 'Jumlah');

                    const sub = document.createElement('span');
                    sub.setAttribute('data-sub', '');
                    sub.className = 'whitespace-nowrap text-right text-sm font-semibold';

                    const remove = document.createElement('button');
                    remove.type = 'button'; remove.setAttribute('data-remove', '');
                    remove.className = 'justify-self-end rounded-lg px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-30';
                    remove.textContent = 'Hapus';
                    remove.addEventListener('click', () => { row.remove(); recalc(); });

                    row.append(select, input, sub, remove);
                    select.addEventListener('change', recalc);
                    input.addEventListener('input', recalc);
                    rowsEl.append(row);
                    recalc();
                };

                root.querySelector('[data-add]').addEventListener('click', () => addRow());
                if (initial.length) initial.forEach((r) => addRow(r.product_id, r.quantity)); else addRow();
            });
        })();
    </script>
@endif
