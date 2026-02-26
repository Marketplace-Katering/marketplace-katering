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