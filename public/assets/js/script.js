// Menangani perpindahan menu aktif
const navItems = document.querySelectorAll('.nav-item');

navItems.forEach(item => {
    item.addEventListener('click', function() {
        navItems.forEach(i => i.classList.remove('active'));
        this.classList.add('active');
    });
});

// Simulasi Logout
document.querySelector('.logout').addEventListener('click', () => {
    if(confirm('Apakah Anda yakin ingin keluar?')) {
        window.location.href = 'login.html';
    }
});