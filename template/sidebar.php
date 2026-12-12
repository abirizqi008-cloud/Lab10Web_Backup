<nav>
    <h3>Menu Navigasi</h3>

    <ul>
        <?php if (Auth::check()): ?>

            <li>
                <a href="/lab10web_backup/dashboard/index">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/lab10web_backup/artikel/index">
                    Daftar Artikel
                </a>
            </li>

            <li>
                <a href="/lab10web_backup/artikel/tambah">
                    Tambah Artikel
                </a>
            </li>

            <li>
                <a href="/lab10web_backup/auth/logout">
                    Logout
                </a>
            </li>

        <?php else: ?>

            <li>
                <a href="/lab10web_backup/auth/login">
                    Login
                </a>
            </li>

            <li>
                <a href="/lab10web_backup/auth/register">
                    Registrasi
                </a>
            </li>

        <?php endif; ?>
    </ul>
</nav>