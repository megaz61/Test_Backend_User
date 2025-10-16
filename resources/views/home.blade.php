<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Users Admin (Laravel + Blade)</title>

    {{-- Link CSS --}}
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>

<body>
    <header class="container">
        <h1>List User</h1>
    </header>

    <main class="container">
        <section class="toolbar">
            <div class="group">
                <input id="searchInput" type="search" placeholder="Cari nama/email..." />
                <select id="limitSelect" aria-label="Limit">
                    <option value="5">5 / halaman</option>
                    <option value="10" selected>10 / halaman</option>
                    <option value="20">20 / halaman</option>
                </select>
                <button id="btnRefresh">Refresh</button>
            </div>
            <div class="group">
                <button id="btnOpenCreate" class="primary">+ Tambah User</button>
            </div>
        </section>

        <section class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width:80px;">ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th style="width:160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyUsers"></tbody>
                </table>
            </div>
            <div class="footer-row">
                <div id="metaInfo" class="muted">Memuat...</div>
                <div class="pager">
                    <button id="btnPrev" disabled>&larr; Prev</button>
                    <span id="pageInfo">-</span>
                    <button id="btnNext" disabled>Next &rarr;</button>
                </div>
            </div>
        </section>

        <dialog id="formDialog">
            <form id="userForm" method="dialog">
                <h3 id="formTitle">Tambah User</h3>
                <input type="hidden" id="userId" />
                <label>Nama <input id="nameInput" type="text" required maxlength="100" /></label>
                <label>Email <input id="emailInput" type="email" required /></label>
                <div class="form-actions">
                    <button id="btnCancel" type="button">Batal</button>
                    <button id="btnSave" class="primary" type="submit">Simpan</button>
                </div>
                <p id="formError" class="error" aria-live="polite"></p>
            </form>
        </dialog>

        <div id="toast" role="status" aria-live="polite"></div>
    </main>

    <footer class="container muted">
        <small>&copy; {{ date('Y') }} By Mikel Ega Wijaya</small>
    </footer>

    {{-- Script --}}
    <script>
        const API_BASE_URL = @json(url('/api'));
    </script>
    <script src="{{ asset('js/home.js') }}"></script>
</body>

</html>
