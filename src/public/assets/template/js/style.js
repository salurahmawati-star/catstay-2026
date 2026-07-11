/* ========================================
   CatStay — Sistem Penitipan Kucing
   app.js
   ======================================== */

'use strict';

/* === STATE === */
const state = {
  currentPage: 'beranda',
  currentUser: null,  // null = tamu
  role: null,         // 'customer' | 'admin'
};

/* ===================================
   NAVIGASI / PAGE ROUTER
=================================== */
function showPage(pageId) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const page = document.getElementById('page-' + pageId);
  if (page) {
    page.classList.add('active');
    state.currentPage = pageId;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // Update active nav link
  document.querySelectorAll('.nav-link').forEach(link => {
    link.classList.toggle('active', link.dataset.page === pageId);
  });

  // Update active sidebar item
  document.querySelectorAll('.sidebar-item').forEach(item => {
    item.classList.toggle('active', item.dataset.page === pageId);
  });
}

/* ===================================
   MODAL HELPERS
=================================== */
function openModal(modalId) {
  const overlay = document.getElementById(modalId);
  if (overlay) {
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
}

function closeModal(modalId) {
  const overlay = document.getElementById(modalId);
  if (overlay) {
    overlay.classList.remove('open');
    document.body.style.overflow = '';
  }
}

// Close modal when clicking overlay
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('open');
    document.body.style.overflow = '';
  }
});

/* ===================================
   TOAST NOTIFICATIONS
=================================== */
function showToast(message, type = 'default', duration = 3000) {
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const icons = { success: '✅', error: '❌', warning: '⚠️', default: 'ℹ️' };
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.innerHTML = `<span>${icons[type] || icons.default}</span><span>${message}</span>`;
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.animation = 'slideInRight 0.3s ease reverse';
    setTimeout(() => toast.remove(), 280);
  }, duration);
}

/* ===================================
   TABS
=================================== */
function initTabs(containerId) {
  const container = document.getElementById(containerId);
  if (!container) return;
  const buttons = container.querySelectorAll('.tab-btn');
  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const targetId = btn.dataset.tab;
      container.querySelectorAll('.tab-panel').forEach(panel => {
        panel.classList.toggle('active', panel.id === targetId);
      });
    });
  });
}

/* ===================================
   AUTH — LOGIN
=================================== */
function handleLogin(e) {
  e.preventDefault();
  const email    = document.getElementById('loginEmail').value.trim();
  const password = document.getElementById('loginPassword').value;
  let valid = true;

  clearFieldError('loginEmail');
  clearFieldError('loginPassword');

  if (!email) { showFieldError('loginEmail', 'Email wajib diisi'); valid = false; }
  else if (!isValidEmail(email)) { showFieldError('loginEmail', 'Format email tidak valid'); valid = false; }
  if (!password) { showFieldError('loginPassword', 'Password wajib diisi'); valid = false; }

  if (!valid) return;

  // Simulasi login
  if (email === 'admin@catstay.id' && password === 'admin123') {
    state.currentUser = { name: 'Admin CatStay', email, role: 'admin' };
    state.role = 'admin';
    showToast('Selamat datang, Admin!', 'success');
    showPage('admin-dashboard');
    showDashboardLayout('admin');
  } else if (password.length >= 8) {
    state.currentUser = { name: 'Siti Rahayu', email, role: 'customer' };
    state.role = 'customer';
    showToast('Login berhasil! Selamat datang kembali.', 'success');
    showPage('customer-dashboard');
    showDashboardLayout('customer');
  } else {
    showFieldError('loginPassword', 'Email atau password salah');
    shakeElement('loginForm');
  }
}

/* ===================================
   AUTH — REGISTER
=================================== */
function handleRegister(e) {
  e.preventDefault();
  const fields = {
    name:     document.getElementById('regName').value.trim(),
    email:    document.getElementById('regEmail').value.trim(),
    phone:    document.getElementById('regPhone').value.trim(),
    password: document.getElementById('regPassword').value,
    confirm:  document.getElementById('regConfirm').value,
  };
  let valid = true;

  ['regName','regEmail','regPhone','regPassword','regConfirm'].forEach(clearFieldError);

  if (!fields.name || fields.name.length < 3)
    { showFieldError('regName', 'Nama minimal 3 karakter'); valid = false; }
  if (!fields.email || !isValidEmail(fields.email))
    { showFieldError('regEmail', 'Format email tidak valid'); valid = false; }
  if (!fields.phone || !isValidPhone(fields.phone))
    { showFieldError('regPhone', 'Format nomor WhatsApp tidak valid (08xxx atau +62xxx)'); valid = false; }
  if (!fields.password || fields.password.length < 8)
    { showFieldError('regPassword', 'Password minimal 8 karakter'); valid = false; }
  if (fields.password !== fields.confirm)
    { showFieldError('regConfirm', 'Konfirmasi password tidak sesuai'); valid = false; }

  if (!valid) return;

  state.currentUser = { name: fields.name, email: fields.email, role: 'customer' };
  state.role = 'customer';
  showToast('Akun berhasil dibuat! Selamat datang di CatStay 🐱', 'success');
  showPage('customer-dashboard');
  showDashboardLayout('customer');
}

/* ===================================
   LAYOUT SWITCHER
=================================== */
function showDashboardLayout(role) {
  document.getElementById('publicNavbar').style.display  = 'none';
  document.getElementById('adminSidebar').style.display  = role === 'admin'    ? 'flex' : 'none';
  document.getElementById('customerSidebar').style.display = role === 'customer' ? 'flex' : 'none';
}

function showPublicLayout() {
  document.getElementById('publicNavbar').style.display  = '';
  document.getElementById('adminSidebar').style.display  = 'none';
  document.getElementById('customerSidebar').style.display = 'none';
}

function logout() {
  state.currentUser = null;
  state.role = null;
  showPublicLayout();
  showPage('beranda');
  showToast('Kamu telah keluar dari akun.', 'default');
}

/* ===================================
   ESTIMASI BIAYA (Real-time)
=================================== */
function updateCostEstimate() {
  const serviceSelect = document.getElementById('orderService');
  const checkIn       = document.getElementById('orderCheckIn');
  const checkOut      = document.getElementById('orderCheckOut');
  const costBox       = document.getElementById('costEstimateBox');

  if (!serviceSelect || !checkIn || !checkOut || !costBox) return;

  const prices = { '': 0, 'standard': 75000, 'premium': 120000, 'vip': 200000 };
  const selectedPrice = prices[serviceSelect.value] || 0;

  if (!checkIn.value || !checkOut.value || !selectedPrice) {
    costBox.innerHTML = '<p style="color:var(--clr-muted);font-size:var(--text-sm);text-align:center;">Pilih layanan dan tanggal untuk melihat estimasi biaya</p>';
    return;
  }

  const inDate  = new Date(checkIn.value);
  const outDate = new Date(checkOut.value);
  const days    = Math.max(0, Math.round((outDate - inDate) / (1000*60*60*24)));

  if (days <= 0) {
    costBox.innerHTML = '<p style="color:var(--clr-error);font-size:var(--text-sm);">⚠️ Tanggal keluar harus setelah tanggal masuk</p>';
    return;
  }

  const subtotal = selectedPrice * days;
  const extra    = 0;
  const total    = subtotal + extra;

  costBox.innerHTML = `
    <div class="cost-row">
      <span>${formatPrice(selectedPrice)} × ${days} hari</span>
      <span>${formatPrice(subtotal)}</span>
    </div>
    <div class="cost-row">
      <span>Biaya tambahan</span>
      <span>${extra > 0 ? formatPrice(extra) : '—'}</span>
    </div>
    <hr class="cost-divider">
    <div class="cost-row cost-total">
      <span>Total Estimasi</span>
      <span>${formatPrice(total)}</span>
    </div>
    <p style="font-size:var(--text-xs);color:var(--clr-muted);margin-top:var(--space-3);">
      * Estimasi ini belum termasuk biaya yang mungkin berubah setelah verifikasi admin.
    </p>
  `;
}

/* ===================================
   FORM ORDER — SUBMIT
=================================== */
function handleOrderSubmit(e) {
  e.preventDefault();
  const cat     = document.getElementById('orderCat').value;
  const service = document.getElementById('orderService').value;
  const checkIn = document.getElementById('orderCheckIn').value;
  const checkOut= document.getElementById('orderCheckOut').value;
  let valid = true;

  ['orderCat','orderService','orderCheckIn','orderCheckOut'].forEach(clearFieldError);

  if (!cat)     { showFieldError('orderCat', 'Pilih kucing'); valid = false; }
  if (!service) { showFieldError('orderService', 'Pilih layanan'); valid = false; }
  if (!checkIn) { showFieldError('orderCheckIn', 'Tanggal masuk wajib diisi'); valid = false; }
  if (!checkOut){ showFieldError('orderCheckOut', 'Tanggal keluar wajib diisi'); valid = false; }

  if (!valid) return;

  const today   = new Date(); today.setHours(0,0,0,0);
  const inDate  = new Date(checkIn);
  const outDate = new Date(checkOut);
  const tomorrow = new Date(today); tomorrow.setDate(today.getDate()+1);

  if (inDate < tomorrow)  { showFieldError('orderCheckIn', 'Tanggal masuk minimal H+1 dari hari ini'); return; }
  if (outDate <= inDate)  { showFieldError('orderCheckOut', 'Tanggal keluar harus setelah tanggal masuk'); return; }

  const code = generateOrderCode();
  showToast(`Pesanan berhasil dibuat! Kode: ${code}`, 'success', 4000);
  showPage('customer-orders');
}

/* ===================================
   FILE UPLOAD — DRAG AND DROP
=================================== */
function initFileUpload(areaId, inputId) {
  const area  = document.getElementById(areaId);
  const input = document.getElementById(inputId);
  if (!area || !input) return;

  area.addEventListener('click', () => input.click());
  area.addEventListener('dragover', (e) => { e.preventDefault(); area.classList.add('dragover'); });
  area.addEventListener('dragleave', () => area.classList.remove('dragover'));
  area.addEventListener('drop', (e) => {
    e.preventDefault();
    area.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file) handleFileSelected(file, area);
  });
  input.addEventListener('change', () => {
    if (input.files[0]) handleFileSelected(input.files[0], area);
  });
}

function handleFileSelected(file, area) {
  const maxSize = 3 * 1024 * 1024;
  const allowed = ['image/jpeg','image/png','image/jpg','application/pdf'];
  if (!allowed.includes(file.type)) { showToast('Format file tidak didukung. Gunakan JPG, PNG, atau PDF.', 'error'); return; }
  if (file.size > maxSize) { showToast('Ukuran file melebihi batas 3MB.', 'error'); return; }

  area.innerHTML = `
    <span class="file-upload-icon">📎</span>
    <p class="file-upload-text"><strong>${file.name}</strong><br>${formatFileSize(file.size)}</p>
    <button type="button" class="btn btn-ghost btn-sm" onclick="resetFileUpload('${area.id}')">Ganti file</button>
  `;
}

function resetFileUpload(areaId) {
  const area = document.getElementById(areaId);
  if (!area) return;
  area.innerHTML = `
    <span class="file-upload-icon">📤</span>
    <p class="file-upload-text"><strong>Klik untuk upload</strong> atau seret file ke sini</p>
    <p class="file-upload-text" style="margin-top:4px">JPG, PNG, PDF · Maks. 3MB</p>
  `;
}

/* ===================================
   CAT PROFILE — CRUD SIMULATION
=================================== */
let cats = [
  { id: 1, name: 'Mochi', breed: 'Persia', age: '2 tahun', gender: 'Betina', weight: '3.2 kg', emoji: '🐱' },
  { id: 2, name: 'Kopi',  breed: 'Domestic Shorthair', age: '1 tahun', gender: 'Jantan', weight: '4.1 kg', emoji: '😸' },
];

function renderCatCards() {
  const grid = document.getElementById('catCardsGrid');
  if (!grid) return;

  let html = cats.map(cat => `
    <div class="cat-card" id="cat-${cat.id}">
      <div class="cat-card-img">${cat.emoji}</div>
      <div class="cat-card-body">
        <div class="cat-card-name">${cat.name}</div>
        <div class="cat-card-breed">${cat.breed}</div>
        <div class="cat-card-tags">
          <span class="cat-tag">${cat.age}</span>
          <span class="cat-tag">${cat.gender}</span>
          <span class="cat-tag">${cat.weight}</span>
        </div>
        <div class="cat-card-actions">
          <button class="btn btn-outline btn-sm" onclick="openEditCatModal(${cat.id})">✏️ Edit</button>
          <button class="btn btn-ghost btn-sm" onclick="deleteCat(${cat.id})" style="color:var(--clr-error)">🗑️ Hapus</button>
        </div>
      </div>
    </div>
  `).join('');

  if (cats.length < 5) {
    html += `
      <button class="cat-add-card" onclick="openModal('modalAddCat')">
        <span class="cat-add-icon">➕</span>
        Tambah Kucing
      </button>
    `;
  }

  grid.innerHTML = html;

  // Update order dropdown
  const catSelect = document.getElementById('orderCat');
  if (catSelect) {
    catSelect.innerHTML = '<option value="">— Pilih kucing —</option>' +
      cats.map(c => `<option value="${c.id}">${c.name} (${c.breed})</option>`).join('');
  }
}

function deleteCat(id) {
  if (!confirm('Hapus data kucing ini?')) return;
  cats = cats.filter(c => c.id !== id);
  renderCatCards();
  showToast('Data kucing berhasil dihapus.', 'success');
}

function openEditCatModal(id) {
  const cat = cats.find(c => c.id === id);
  if (!cat) return;
  document.getElementById('editCatName').value   = cat.name;
  document.getElementById('editCatBreed').value  = cat.breed;
  document.getElementById('editCatAge').value    = cat.age;
  document.getElementById('editCatGender').value = cat.gender;
  document.getElementById('editCatWeight').value = cat.weight;
  document.getElementById('editCatId').value     = id;
  openModal('modalEditCat');
}

function handleAddCat(e) {
  e.preventDefault();
  const name   = document.getElementById('addCatName').value.trim();
  const breed  = document.getElementById('addCatBreed').value;
  const age    = document.getElementById('addCatAge').value.trim();
  const gender = document.getElementById('addCatGender').value;
  const weight = document.getElementById('addCatWeight').value.trim();

  if (!name || name.length < 2) { showFieldError('addCatName', 'Nama minimal 2 karakter'); return; }
  if (!breed)  { showFieldError('addCatBreed', 'Pilih ras kucing'); return; }
  if (!age)    { showFieldError('addCatAge', 'Usia wajib diisi'); return; }
  if (!gender) { showFieldError('addCatGender', 'Pilih jenis kelamin'); return; }
  if (!weight) { showFieldError('addCatWeight', 'Berat badan wajib diisi'); return; }

  if (cats.length >= 5) { showToast('Maksimal 5 kucing per pelanggan.', 'error'); return; }

  const emojis = ['🐱','😸','🐈','🐾','😺'];
  cats.push({
    id: Date.now(), name, breed, age: age + ' tahun',
    gender, weight: weight + ' kg',
    emoji: emojis[cats.length % emojis.length]
  });

  renderCatCards();
  closeModal('modalAddCat');
  document.getElementById('addCatForm').reset();
  showToast(`${name} berhasil ditambahkan! 🐱`, 'success');
}

function handleEditCat(e) {
  e.preventDefault();
  const id     = +document.getElementById('editCatId').value;
  const name   = document.getElementById('editCatName').value.trim();
  const breed  = document.getElementById('editCatBreed').value;
  const age    = document.getElementById('editCatAge').value.trim();
  const gender = document.getElementById('editCatGender').value;
  const weight = document.getElementById('editCatWeight').value.trim();

  const cat = cats.find(c => c.id === id);
  if (!cat) return;
  cat.name   = name;
  cat.breed  = breed;
  cat.age    = age;
  cat.gender = gender;
  cat.weight = weight;

  renderCatCards();
  closeModal('modalEditCat');
  showToast(`Data ${name} berhasil diperbarui.`, 'success');
}

/* ===================================
   ADMIN — VERIFIKASI PESANAN
=================================== */
function verifyOrder(orderId, action) {
  const label = action === 'approve' ? 'dikonfirmasi' : 'ditolak';
  showToast(`Pesanan #${orderId} berhasil ${label}.`, action === 'approve' ? 'success' : 'error');
  // Update badge in table row
  const row = document.getElementById('order-row-' + orderId);
  if (row) {
    const badge = row.querySelector('.badge');
    if (badge && action === 'approve') {
      badge.className = 'badge badge-confirmed';
      badge.textContent = '● Dikonfirmasi';
    } else if (badge) {
      badge.className = 'badge badge-rejected';
      badge.textContent = '● Ditolak';
    }
  }
}

/* ===================================
   ADMIN — UPDATE STATUS PESANAN
=================================== */
function updateOrderStatus(orderId, newStatus) {
  const labels = {
    'confirmed': 'Dikonfirmasi',
    'boarding':  'Kucing Dalam Penitipan',
    'done':      'Selesai',
  };
  showToast(`Status pesanan #${orderId} diubah ke "${labels[newStatus] || newStatus}".`, 'success');
}

/* ===================================
   DATETIME HELPERS
=================================== */
function setMinDates() {
  const checkIn = document.getElementById('orderCheckIn');
  if (!checkIn) return;
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  checkIn.min = tomorrow.toISOString().split('T')[0];

  checkIn.addEventListener('change', () => {
    const checkOut = document.getElementById('orderCheckOut');
    if (checkOut && checkIn.value) {
      const minOut = new Date(checkIn.value);
      minOut.setDate(minOut.getDate() + 1);
      checkOut.min = minOut.toISOString().split('T')[0];
    }
    updateCostEstimate();
  });
}

/* ===================================
   SEARCH / FILTER
=================================== */
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  if (!input || !table) return;

  input.addEventListener('input', () => {
    const query = input.value.toLowerCase();
    const rows  = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
  });
}

/* ===================================
   VALIDATION HELPERS
=================================== */
function isValidEmail(email) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email); }
function isValidPhone(phone) { return /^(\+62|08)\d{8,12}$/.test(phone.replace(/\s/g,'')); }

function showFieldError(fieldId, msg) {
  const field = document.getElementById(fieldId);
  if (!field) return;
  field.classList.add('is-invalid');
  const err = document.createElement('span');
  err.className = 'form-error field-err';
  err.textContent = msg;
  field.parentNode.appendChild(err);
}

function clearFieldError(fieldId) {
  const field = document.getElementById(fieldId);
  if (!field) return;
  field.classList.remove('is-invalid');
  field.parentNode.querySelectorAll('.field-err').forEach(e => e.remove());
}

function shakeElement(elId) {
  const el = document.getElementById(elId);
  if (!el) return;
  el.style.animation = 'none';
  el.offsetHeight;
  el.style.animation = 'shake 0.4s ease';
  setTimeout(() => el.style.animation = '', 400);
}

/* Shake animation */
const shakeStyle = document.createElement('style');
shakeStyle.textContent = `@keyframes shake { 0%,100%{transform:translateX(0)} 20%,60%{transform:translateX(-8px)} 40%,80%{transform:translateX(8px)} }`;
document.head.appendChild(shakeStyle);

/* ===================================
   FORMAT HELPERS
=================================== */
function formatPrice(n) {
  return 'Rp ' + n.toLocaleString('id-ID');
}
function formatFileSize(bytes) {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1024*1024) return (bytes/1024).toFixed(1) + ' KB';
  return (bytes/(1024*1024)).toFixed(1) + ' MB';
}
function generateOrderCode() {
  const now = new Date();
  const date = now.getFullYear().toString()
    + String(now.getMonth()+1).padStart(2,'0')
    + String(now.getDate()).padStart(2,'0');
  const seq  = String(Math.floor(Math.random()*9999)+1).padStart(4,'0');
  return `CS-${date}-${seq}`;
}

/* ===================================
   SMOOTH COUNTER (Dashboard)
=================================== */
function animateCounter(el, target, duration = 1000) {
  if (!el) return;
  let start = 0;
  const step = target / (duration / 16);
  const run = () => {
    start = Math.min(start + step, target);
    el.textContent = Math.round(start).toLocaleString('id-ID');
    if (start < target) requestAnimationFrame(run);
  };
  requestAnimationFrame(run);
}

function animateStats() {
  document.querySelectorAll('[data-count]').forEach(el => {
    const target = +el.dataset.count;
    animateCounter(el, target, 900);
  });
}

/* ===================================
   INTERSECTION OBSERVER (Scroll animation)
=================================== */
function initScrollReveal() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.service-card, .feature-card, .testimonial-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(el);
  });
}

/* ===================================
   INIT
=================================== */
document.addEventListener('DOMContentLoaded', () => {
  // Nav links
  document.querySelectorAll('[data-page]').forEach(el => {
    el.addEventListener('click', (e) => {
      e.preventDefault();
      showPage(el.dataset.page);
    });
  });

  // Auth forms
  const loginForm = document.getElementById('loginForm');
  if (loginForm) loginForm.addEventListener('submit', handleLogin);

  const registerForm = document.getElementById('registerForm');
  if (registerForm) registerForm.addEventListener('submit', handleRegister);

  // Order form
  const orderForm = document.getElementById('orderForm');
  if (orderForm) orderForm.addEventListener('submit', handleOrderSubmit);

  // Add/Edit cat forms
  const addCatForm  = document.getElementById('addCatForm');
  if (addCatForm)  addCatForm.addEventListener('submit', handleAddCat);

  const editCatForm = document.getElementById('editCatForm');
  if (editCatForm) editCatForm.addEventListener('submit', handleEditCat);

  // Cost estimate listeners
  ['orderService','orderCheckIn','orderCheckOut'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('change', updateCostEstimate);
  });

  // File uploads
  initFileUpload('paymentUploadArea', 'paymentFile');
  initFileUpload('conditionUploadArea', 'conditionFile');

  // Date constraints
  setMinDates();

  // Tabs
  ['customerOrdersTabs', 'adminOrdersTabs'].forEach(initTabs);

  // Table search
  filterTable('adminOrderSearch', 'adminOrdersTable');
  filterTable('adminCustomerSearch', 'adminCustomersTable');

  // Scroll reveal (public pages only)
  initScrollReveal();

  // Modal close buttons
  document.querySelectorAll('.modal-close').forEach(btn => {
    btn.addEventListener('click', () => {
      const overlay = btn.closest('.modal-overlay');
      if (overlay) {
        overlay.classList.remove('open');
        document.body.style.overflow = '';
      }
    });
  });

  // Initial cat render
  renderCatCards();

  // Show initial page
  showPage('beranda');
  showPublicLayout();
});