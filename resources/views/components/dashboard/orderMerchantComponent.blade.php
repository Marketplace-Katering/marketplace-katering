<header class="top-header">
    <div>
        <h1>History Pembelian</h1>
        <p style="color: var(--text-muted); font-size: 14px;">Pantau semua transaksi dan unduh invoice Anda</p>
    </div>
    <div class="header-tools">
        <div class="search-bar">
            <i class="ri-search-line"></i>
            <input type="text" id="searchHistory" placeholder="Cari No. Pesanan...">
        </div>
    </div>
</header>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Tanggal</th>
                <th>Menu</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody id="historyTable">
            @forelse($orders as $order)
                <tr>
                    <td>
                        <strong>#{{ $order->invoice_number }}</strong>
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}
                    </td>

                    <td>
                        <div class="menu-list-cell">
                            {{ $order->items->first()->menu->name }} ({{ $order->items->first()->quantity }}x)
                        </div>
                    </td>

                    <td>
                        <span class="total-price">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </span>
                    </td>

                    <td>
                        <form action="{{ route('merchant.orders.updateStatus', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <select name="status" onchange="this.form.submit()"
                                class="status-select status-{{ $order->status }}">

                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                            </select>
                        </form>
                    </td>

                    <td>
                        <div class="action-buttons">
                            @if (in_array($order->status, ['confirmed', 'completed']))
                                <button type="button" class="btn-invoice" onclick="showInvoice({{ $order->id }})">
                                    <i class="ri-file-list-3-line"></i> Invoice
                                </button>
                            @else
                                <button class="btn-invoice" disabled style="opacity:0.5; cursor:not-allowed;">
                                    <i class="ri-file-list-3-line"></i> Invoice
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('components.dashboard.invoiceCustomerComponent')
