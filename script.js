// Fungsi untuk animasi scroll
function handleScrollAnimation() {
    const elements = document.querySelectorAll('.fade-in');
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        
        if (elementTop < windowHeight - 100) {
            element.classList.add('visible');
        }
    });
}

// Inisialisasi animasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    handleScrollAnimation();
    
    // Event listener untuk scroll
    window.addEventListener('scroll', handleScrollAnimation);
    
    // Event listener untuk form
    document.getElementById('flower-form').addEventListener('submit', handleFormSubmit);
    
    // Event listener untuk tombol tambah favorit
    document.querySelectorAll('.add-favorite').forEach(button => {
        button.addEventListener('click', addToFavorites);
    });
    
    // Event listener untuk tombol hapus favorit
    document.querySelectorAll('.remove-favorite').forEach(button => {
        button.addEventListener('click', removeFromFavorites);
    });
});

// Fungsi untuk menampilkan notifikasi
function showNotification(message) {
    const notification = document.getElementById('notification');
    notification.textContent = message;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Fungsi untuk menangani pengiriman formulir
function handleFormSubmit(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    fetch('save_question.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(`Terima kasih ${data.name}! Pertanyaan Anda tentang ${data.flower} telah disimpan.`);
            event.target.reset();
        } else {
            showNotification('Gagal mengirim pertanyaan: ' + data.message);
        }
    })
    .catch(error => {
        showNotification('Terjadi kesalahan: ' + error);
    });
}

// Fungsi untuk menambahkan bunga ke daftar favorit
function addToFavorites(event) {
    const flowerName = event.target.getAttribute('data-flower');
    
    fetch('save_favorite.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'flower_name=' + encodeURIComponent(flowerName) + '&action=add'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(`${flowerName} telah ditambahkan ke daftar favorit!`);
            // Refresh favorites list
            loadFavorites();
        } else {
            showNotification(`${flowerName} sudah ada di daftar favorit!`);
        }
    })
    .catch(error => {
        showNotification('Terjadi kesalahan: ' + error);
    });
}

// Fungsi untuk menghapus bunga dari daftar favorit
function removeFromFavorites(event) {
    const flowerName = event.target.getAttribute('data-flower');
    
    if (!confirm(`Apakah Anda yakin ingin menghapus ${flowerName} dari favorit?`)) {
        return;
    }
    
    fetch('save_favorite.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'flower_name=' + encodeURIComponent(flowerName) + '&action=remove'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(`${flowerName} telah dihapus dari daftar favorit.`);
            // Remove from UI
            event.target.parentElement.remove();
            
            // Refresh list if empty
            const list = document.getElementById('favorites-list');
            if (list.children.length === 0) {
                list.innerHTML = '<li>Belum ada bunga favorit. Tambahkan beberapa bunga!</li>';
            }
        } else {
            showNotification('Gagal menghapus: ' + data.message);
        }
    })
    .catch(error => {
        showNotification('Terjadi kesalahan: ' + error);
    });
}

// Fungsi untuk memuat ulang daftar favorit
function loadFavorites() {
    fetch('get_favorites.php')
    .then(response => response.json())
    .then(data => {
        const list = document.getElementById('favorites-list');
        list.innerHTML = '';
        
        if (data.length === 0) {
            list.innerHTML = '<li>Belum ada bunga favorit. Tambahkan beberapa bunga!</li>';
            return;
        }
        
        data.forEach(flower => {
            const listItem = document.createElement('li');
            listItem.innerHTML = `
                ${flower}
                <button class="remove-favorite" data-flower="${flower}">Hapus</button>
            `;
            list.appendChild(listItem);
            
            // Add event listener to new remove button
            listItem.querySelector('.remove-favorite').addEventListener('click', removeFromFavorites);
        });
    })
    .catch(error => {
        console.error('Error loading favorites:', error);
    });
}