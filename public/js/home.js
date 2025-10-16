const $ = (id) => document.getElementById(id);
const els = {
  tbody: $("tbodyUsers"),
  search: $("searchInput"),
  limit: $("limitSelect"),
  btnPrev: $("btnPrev"),
  btnNext: $("btnNext"),
  pageInfo: $("pageInfo"),
  metaInfo: $("metaInfo"),
  btnRefresh: $("btnRefresh"),
  dialog: $("formDialog"),
  form: $("userForm"),
  formTitle: $("formTitle"),
  id: $("userId"),
  name: $("nameInput"),
  email: $("emailInput"),
  btnOpenCreate: $("btnOpenCreate"),
  btnCancel: $("btnCancel"),
  formError: $("formError"),
  toast: $("toast"),
};

const state = { q: "", limit: 10, page: 1, lastPage: 1, total: 0 };
function toast(m, ok = true) {
  els.toast.textContent = m;
  els.toast.style.borderColor = ok ? "var(--border)" : "var(--danger)";
  els.toast.classList.add("show");
  setTimeout(() => els.toast.classList.remove("show"), 2000);
}

const escapeHtml = (s) =>
  s.replace(/[&<>"']/g, (ch) =>
    ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[ch])
  );

async function api(method, path, body) {
  const r = await fetch(`${API_BASE_URL}${path}`, {
    method,
    headers: { "Content-Type": "application/json" },
    body: body ? JSON.stringify(body) : undefined,
  });
  const d = await r.json().catch(() => ({}));
  if (!r.ok || d?.success === false) {
    throw { status: r.status, data: d, message: d?.message || `HTTP ${r.status}` };
  }
  return d;
}

const row = (u) =>
  `<tr><td>${u.id}</td><td>${escapeHtml(u.name)}</td><td>${escapeHtml(
    u.email
  )}</td><td><div class="group"><button data-act="edit" data-id="${u.id}">Edit</button><button class="danger" data-act="delete" data-id="${u.id}">Hapus</button></div></td></tr>`;

async function load() {
  els.metaInfo.textContent = "Memuat...";
  els.tbody.innerHTML = `<tr><td colspan="4">Loading...</td></tr>`;
  const qs = new URLSearchParams({ q: state.q, page: state.page, limit: state.limit }).toString();
  try {
    const r = await api("GET", `/users?${qs}`);
    const items = r.data || [];
    const m = r.meta || {};
    state.total = m.total ?? 0;
    state.lastPage = m.last_page ?? 1;
    els.tbody.innerHTML = items.length
      ? items.map(row).join("")
      : `<tr><td colspan="4">Data kosong.</td></tr>`;
    els.pageInfo.textContent = `Hal ${m.current_page ?? state.page} / ${state.lastPage}`;
    els.metaInfo.textContent = `Total: ${state.total}`;
    els.btnPrev.disabled = state.page <= 1;
    els.btnNext.disabled = state.page >= state.lastPage;
  } catch (e) {
    els.tbody.innerHTML = `<tr><td colspan="4">Gagal memuat</td></tr>`;
    els.metaInfo.textContent = e.message || "Error";
  }
}

function openCreate() {
  els.formTitle.textContent = "Tambah User";
  els.id.value = "";
  els.name.value = "";
  els.email.value = "";
  els.formError.textContent = "";
  els.dialog.showModal();
  els.name.focus();
}
function openEdit(u) {
  els.formTitle.textContent = "Edit User";
  els.id.value = u.id;
  els.name.value = u.name;
  els.email.value = u.email;
  els.formError.textContent = "";
  els.dialog.showModal();
  els.name.focus();
}
async function getUser(id) {
  return (await api("GET", `/users/${id}`)).data;
}
async function save(e) {
  e.preventDefault();
  const payload = { name: els.name.value.trim(), email: els.email.value.trim() };
  if (!payload.name || !payload.email) {
    els.formError.textContent = "Nama & email wajib diisi.";
    return;
  }
  try {
    if (els.id.value) {
      await api("PUT", `/users/${els.id.value}`, payload);
      toast("User diperbarui");
    } else {
      await api("POST", `/users`, payload);
      toast("User ditambahkan");
    }
    els.dialog.close();
    await load();
  } catch (err) {
    els.formError.textContent =
      err?.data?.errors?.email?.[0] || err.message || "Gagal menyimpan.";
  }
}
async function del(id) {
  if (!confirm("Hapus user ini?")) return;
  try {
    await api("DELETE", `/users/${id}`);
    toast("User dihapus");
    await load();
  } catch (e) {
    toast(e.message || "Gagal menghapus", false);
  }
}

els.btnOpenCreate.addEventListener("click", openCreate);
els.btnCancel.addEventListener("click", () => els.dialog.close());
els.form.addEventListener("submit", save);
els.btnRefresh.addEventListener("click", () => {
  state.page = 1;
  load();
});
els.search.addEventListener("input", (e) => {
  state.q = e.target.value;
  state.page = 1;
  deb();
});
els.limit.addEventListener("change", (e) => {
  state.limit = parseInt(e.target.value, 10) || 10;
  state.page = 1;
  load();
});
els.btnPrev.addEventListener("click", () => {
  if (state.page > 1) {
    state.page--;
    load();
  }
});
els.btnNext.addEventListener("click", () => {
  if (state.page < state.lastPage) {
    state.page++;
    load();
  }
});
$("tbodyUsers").addEventListener("click", async (e) => {
  const b = e.target.closest("button");
  if (!b) return;
  const act = b.dataset.act,
    id = b.dataset.id;
  if (act === "edit") {
    const u = await getUser(id);
    openEdit(u);
  }
  if (act === "delete") {
    del(id);
  }
});

let t = null;
const deb = () => {
  clearTimeout(t);
  t = setTimeout(load, 350);
};

load();
