<div class="modal-overlay" id="modalInvoice">
    <div class="modal-card invoice-card">
        <div class="modal-header">
            <div class="invoice-brand">
                <h2>INVOICE</h2>
            </div>
            <button class="btn-close" onclick="closeInvoice()">
                <i class="ri-close-line"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="invoice-meta">
                <div class="meta-left">
                    <p>
                        <span>No. Pesanan:</span>
                        <strong id="invNumber"></strong>
                    </p>
                    <p>
                        <span>Tanggal:</span>
                        <span id="invDate"></span>
                    </p>
                </div>
            </div>

            <!-- TABLE HARUS ADA -->
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th style="text-align:center;">Qty</th>
                        <th style="text-align:right;">Harga</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody id="invItems"></tbody>
            </table>

            <div class="invoice-total">
                <p>Total Pembayaran</p>
                <h3><span id="invTotal"></span></h3>
            </div>
        </div>

        <div class="modal-footer">
            {{-- <button class="btn-outline" onclick="window.print()">
                <i class="ri-printer-line"></i> Cetak PDF
            </button> --}}
            <button class="btn-primary" onclick="closeInvoice()" style="width:auto;">
                Selesai
            </button>
        </div>
    </div>
</div>