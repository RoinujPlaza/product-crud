// JavaScript Application
let currentEditId = null;
let deleteProductId = null;

// ─── Theme Toggle ───────────────────────────────────────────
function toggleTheme() {
  const root = document.documentElement;
  const current = root.getAttribute('data-theme');
  const next = current === 'dark' ? 'light' : 'dark';
  
  root.setAttribute('data-theme', next);
  localStorage.setItem('theme', next);
  updateThemeIcon(next);
}

function updateThemeIcon(theme) {
  document.getElementById('theme-icon').textContent = theme === 'dark' ? '🌙' : '☀️';
}

// Load saved theme
const savedTheme = localStorage.getItem('theme') || 'dark';
document.documentElement.setAttribute('data-theme', savedTheme);
updateThemeIcon(savedTheme);

// ─── API Base URL ───────────────────────────────────────────
const API_BASE = window.location.origin + '/SIMPLE-CRUD/api';

// ─── Load Products ──────────────────────────────────────────
async function loadProducts(search = '', category = '') {
  try {
    let url = `${API_BASE}/products`;
    const params = new URLSearchParams();
    if (search) params.append('search', search);
    if (category) params.append('category', category);
    if (params.toString()) url += '?' + params.toString();

    const res = await fetch(url);
    const data = await res.json();

    if (!data.success) {
      showAlert('Error loading products: ' + data.message, 'error');
      return;
    }

    renderProductsTable(data.data);
    updateStats(data.data);
  } catch (error) {
    showAlert('Network error: ' + error.message, 'error');
  }
}

// ─── Render Table ───────────────────────────────────────────
function renderProductsTable(products) {
  const tbody = document.getElementById('products-tbody');
  
  if (products.length === 0) {
    tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 32px; color: var(--text-muted);">No products found</td></tr>';
    return;
  }

  tbody.innerHTML = products.map(p => `
    <tr>
      <td><strong>${escapeHtml(p.name)}</strong></td>
      <td><span class="text-muted">${p.category || '—'}</span></td>
      <td>₱${parseFloat(p.price).toFixed(2)}</td>
      <td>${p.stock} units</td>
      <td>
        <div class="actions">
          <button class="btn-icon" onclick="editProduct(${p.id})" title="Edit">✎</button>
          <button class="btn-icon danger" onclick="openDeleteModal(${p.id}, '${escapeHtml(p.name)}')" title="Delete">🗑</button>
        </div>
      </td>
    </tr>
  `).join('');
}

// ─── Update Stats ───────────────────────────────────────────
function updateStats(products) {
  const totalCount = products.length;
  const totalStock = products.reduce((sum, p) => sum + (p.stock || 0), 0);
  const categories = new Set(products.map(p => p.category).filter(Boolean)).size;

  document.getElementById('stat-total').textContent = totalCount;
  document.getElementById('stat-stock').textContent = totalStock;
  document.getElementById('stat-categories').textContent = categories;
}

// ─── Form Handlers ──────────────────────────────────────────
async function handleSaveProduct(e) {
  e.preventDefault();
  
  const payload = {
    name: document.getElementById('form-name').value,
    category: document.getElementById('form-category').value,
    price: parseFloat(document.getElementById('form-price').value),
    stock: parseInt(document.getElementById('form-stock').value),
  };

  try {
    let url = `${API_BASE}/products`;
    let method = 'POST';

    if (currentEditId) {
      url += `?id=${currentEditId}`;
      method = 'PUT';
    }

    const res = await fetch(url, {
      method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });

    const data = await res.json();

    if (!data.success) {
      showAlert(data.message || 'Operation failed', 'error');
      return;
    }

    showAlert(data.message || (currentEditId ? 'Product updated!' : 'Product created!'), 'success');
    resetForm();
    loadProducts();
  } catch (error) {
    showAlert('Error: ' + error.message, 'error');
  }
}

function resetForm() {
  document.getElementById('product-form').reset();
  currentEditId = null;
}

async function editProduct(id) {
  try {
    const res = await fetch(`${API_BASE}/products?id=${id}`);
    const data = await res.json();

    if (!data.success || !data.data) {
      showAlert('Product not found', 'error');
      return;
    }

    const p = data.data;
    document.getElementById('form-name').value = p.name;
    document.getElementById('form-category').value = p.category || '';
    document.getElementById('form-price').value = p.price;
    document.getElementById('form-stock').value = p.stock;
    
    currentEditId = id;
    document.querySelector('.sidebar').scrollIntoView({ behavior: 'smooth' });
  } catch (error) {
    showAlert('Error: ' + error.message, 'error');
  }
}

function openDeleteModal(id, name) {
  deleteProductId = id;
  document.getElementById('delete-message').textContent = `Are you sure you want to delete "${name}"? This action cannot be undone.`;
  document.getElementById('delete-modal').classList.add('active');
}

function closeDeleteModal() {
  document.getElementById('delete-modal').classList.remove('active');
  deleteProductId = null;
}

async function confirmDelete() {
  if (!deleteProductId) return;

  try {
    const res = await fetch(`${API_BASE}/products?id=${deleteProductId}`, {
      method: 'DELETE',
    });

    const data = await res.json();

    if (!data.success) {
      showAlert(data.message || 'Delete failed', 'error');
      return;
    }

    showAlert('Product deleted successfully', 'success');
    closeDeleteModal();
    loadProducts();
  } catch (error) {
    showAlert('Error: ' + error.message, 'error');
  }
}

// ─── Search Handler ────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('search-input').addEventListener('keyup', (e) => {
    loadProducts(e.target.value.trim());
  });
  loadProducts();
});

// ─── Alerts ────────────────────────────────────────────────
function showAlert(message, type = 'success') {
  const container = document.getElementById('alerts-container');
  const alert = document.createElement('div');
  alert.className = `alert ${type}`;
  alert.textContent = message;
  container.appendChild(alert);

  setTimeout(() => alert.remove(), 4000);
}

// ─── Utilities ──────────────────────────────────────────────
function escapeHtml(text) {
  const map = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;',
  };
  return text.replace(/[&<>"']/g, m => map[m]);
}
