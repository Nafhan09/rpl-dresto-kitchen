<nav class="navbar navbar-expand navbar-dark sticky-top">
    <div class="container-lg">
        <a class="navbar-brand" href="Dashboard"><i class="bi bi-fork-knife"></i> D'Resto Kitchen</a>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <?php
                        // cek apakah session username ada jika tidak tampilkan guest
                        echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
                        ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-2">                                            
                        <li><a class="dropdown-item" href="/RPL/login.php" id="logout-link"><i class="bi bi-box-arrow-in-left"></i> Logout</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const logoutButton = document.getElementById('logout-link');
    
    if (logoutButton) {
        logoutButton.addEventListener('click', function(e) {
            e.preventDefault(); // mencegah link langsung berjalan
            const logoutUrl = this.href;

            Swal.fire({
                title: 'Konfirmasi Logout',
                text: "Apakah Anda yakin ingin keluar dari sesi ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // mengarahkan ke halman logout
                    window.location.href = logoutUrl;
                }
            });
        });
    }
});
</script>