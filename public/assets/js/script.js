// --- FUNGSI GLOBAL (Bisa dipanggil dari onclick HTML) ---

function openAddModal() {
    const modal = document.getElementById('modalAddMenu');
    if(modal) modal.classList.add('active');
}

function openEditModal(id, name, price, description, photo) {
    const modal = document.getElementById('modalEditMenu');
    const form = document.getElementById('formEditMenu');

    // Set action form (Sesuaikan dengan route Laravel kamu)
    if(form) form.action = `/merchant/menu/${id}`; 

    // Isi input
    document.getElementById('editName').value = name;
    document.getElementById('editPrice').value = price;
    document.getElementById('editDescription').value = description || '';

    // Preview foto
    const preview = document.getElementById('previewPhoto');
    if (preview) {
        if (photo) {
            preview.innerHTML = `<img src="/storage/${photo}" width="100" style="border-radius:8px;">`;
        } else {
            preview.innerHTML = `<img src="https://via.placeholder.com/80" width="80" style="border-radius:8px; opacity:0.5;">`;
        }
    }

    if(modal) modal.classList.add('active');
}

function closeModal() {
    document.getElementById('modalAddMenu').classList.remove('active');
    document.getElementById('modalEditMenu').classList.remove('active');
}

// --- LOGIKA SAAT DOM SIAP ---
document.addEventListener('DOMContentLoaded', function() {
    
    // Fitur Ganti Nama Foto
    const fileInput = document.getElementById('menuPhoto');
    const fileNameLabel = document.getElementById('fileName');
    
    if (fileInput && fileNameLabel) {
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                fileNameLabel.textContent = this.files[0].name;
                fileNameLabel.style.color = "var(--primary)";
            }
        });
    }

    // Fitur Search
    const searchInput = document.getElementById('searchMenu');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            let value = this.value.toLowerCase();
            let rows = document.querySelectorAll('#menuTable tr');
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
            });
        });
    }

    // Klik Luar Modal untuk Tutup
    window.addEventListener('click', function(e) {
        const addModal = document.getElementById('modalAddMenu');
        const editModal = document.getElementById('modalEditMenu');
        if (e.target === addModal) closeModal();
        if (e.target === editModal) closeModal();
    });
});

document.getElementById('searchMenuGrid').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll('.menu-card');

    cards.forEach(card => {
        // Cari teks di dalam judul h3 dan deskripsi p
        let title = card.querySelector('h3').innerText.toLowerCase();
        let desc = card.querySelector('p').innerText.toLowerCase();
        
        if (title.includes(value) || desc.includes(value)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

document.getElementById('searchMenuGrid').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll('.menu-card');

    cards.forEach(card => {
        // Cari teks di dalam judul h3 dan deskripsi p
        let title = card.querySelector('h3').innerText.toLowerCase();
        let desc = card.querySelector('p').innerText.toLowerCase();
        
        if (title.includes(value) || desc.includes(value)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

function showInvoice(orderId) {

    fetch(`/orders/${orderId}/invoice`)
        .then(res => {
            if (!res.ok) throw new Error("Invoice belum tersedia");
            return res.json();
        })
        .then(data => {

            document.getElementById('invNumber').innerText = data.invoice_number;
            document.getElementById('invDate').innerText =
                new Date(data.created_at).toLocaleDateString('id-ID');

            let itemsHtml = '';
            data.items.forEach(item => {
                itemsHtml += `
                    <tr>
                        <td><strong>${item.menu.name}</strong></td>
                        <td style="text-align:center;">${item.quantity}</td>
                        <td style="text-align:right;">Rp ${Number(item.price).toLocaleString('id-ID')}</td>
                        <td style="text-align:right;">Rp ${Number(item.subtotal).toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });

            document.getElementById('invItems').innerHTML = itemsHtml;

            document.getElementById('invTotal').innerText =
                "Rp " + Number(data.total_price).toLocaleString('id-ID');

            document.getElementById('modalInvoice').classList.add('active');
        })
        .catch(err => alert(err.message));
}

function closeInvoice() {
    document.getElementById('modalInvoice').classList.remove('active');
}