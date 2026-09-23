<template>
  <div class="nb-layout">
    <!-- TOP NAVIGATION BAR -->
    <header class="nb-header">
      <div class="nb-brand">
        <div class="nb-logo-icon">⚡</div>
        <div class="nb-brand-text">
          <h1 class="nb-title">MONSTER CRUD</h1>
          <span class="nb-subtitle">NEO-BRUTALISM // BLUE & WHITE EDITION</span>
        </div>
      </div>

      <div class="nb-header-actions">
        <button type="button" @click="createRandom" class="nb-btn nb-btn-sky">
          <span>🎲</span> Acak Cepat
        </button>
        <button type="button" @click="openCreateModal" class="nb-btn nb-btn-primary">
          <span>＋</span> Buat Monster
        </button>
      </div>
    </header>

    <!-- METRICS & STATS BAR -->
    <section class="nb-stats-bar">
      <div class="nb-stat-card" @click="selectedFilter = 'all'" :class="{ active: selectedFilter === 'all' }">
        <span class="nb-stat-label">TOTAL MONSTER</span>
        <span class="nb-stat-value">{{ cruds.length }}</span>
      </div>
      <div class="nb-stat-card nb-stat-blue" @click="selectedFilter = 'blue'" :class="{ active: selectedFilter === 'blue' }">
        <span class="nb-stat-label">BIRU</span>
        <span class="nb-stat-value">{{ countByColor('blue') }}</span>
      </div>
      <div class="nb-stat-card nb-stat-red" @click="selectedFilter = 'red'" :class="{ active: selectedFilter === 'red' }">
        <span class="nb-stat-label">MERAH</span>
        <span class="nb-stat-value">{{ countByColor('red') }}</span>
      </div>
      <div class="nb-stat-card nb-stat-green" @click="selectedFilter = 'green'" :class="{ active: selectedFilter === 'green' }">
        <span class="nb-stat-label">HIJAU</span>
        <span class="nb-stat-value">{{ countByColor('green') }}</span>
      </div>
    </section>

    <!-- SEARCH & FILTER CONTROLS -->
    <section class="nb-toolbar">
      <div class="nb-search-box">
        <span class="nb-search-icon">🔍</span>
        <input
          type="text"
          v-model="searchQuery"
          placeholder="Cari monster berdasarkan nama..."
          class="nb-search-input"
        />
        <button v-if="searchQuery" @click="searchQuery = ''" class="nb-search-clear" title="Bersihkan">✕</button>
      </div>

      <div class="nb-filter-pills">
        <button
          type="button"
          class="nb-pill-btn"
          :class="{ active: selectedFilter === 'all' }"
          @click="selectedFilter = 'all'"
        >
          Semua ({{ cruds.length }})
        </button>
        <button
          type="button"
          class="nb-pill-btn nb-pill-blue"
          :class="{ active: selectedFilter === 'blue' }"
          @click="selectedFilter = 'blue'"
        >
          🔵 Biru ({{ countByColor('blue') }})
        </button>
        <button
          type="button"
          class="nb-pill-btn nb-pill-red"
          :class="{ active: selectedFilter === 'red' }"
          @click="selectedFilter = 'red'"
        >
          🔴 Merah ({{ countByColor('red') }})
        </button>
        <button
          type="button"
          class="nb-pill-btn nb-pill-green"
          :class="{ active: selectedFilter === 'green' }"
          @click="selectedFilter = 'green'"
        >
          🟢 Hijau ({{ countByColor('green') }})
        </button>
      </div>

      <div class="nb-sort-wrapper">
        <select v-model="sortOrder" class="nb-select nb-select-sm">
          <option value="newest">Terbaru (ID Terbesar)</option>
          <option value="oldest">Terlama (ID Terkecil)</option>
          <option value="alpha">Nama (A-Z)</option>
        </select>
      </div>
    </section>

    <!-- MONSTERS GRID -->
    <main class="nb-main-content">
      <div v-if="filteredCruds.length > 0" class="nb-grid">
        <crud-component
          v-for="crud in filteredCruds"
          v-bind="crud"
          :key="crud.id"
          @update="update"
          @delete="del"
        ></crud-component>
      </div>

      <!-- EMPTY STATE -->
      <div v-else class="nb-empty-state">
        <div class="nb-empty-icon">👾</div>
        <h3 class="nb-empty-title">Tidak Ada Monster Ditemukan!</h3>
        <p class="nb-empty-desc">
          <template v-if="searchQuery || selectedFilter !== 'all'">
            Tidak ada monster yang cocok dengan filter pencarian saat ini.
          </template>
          <template v-else>
            Daftar monster saat ini masih kosong. Buat monstermu sekarang!
          </template>
        </p>
        <div class="nb-empty-actions">
          <button v-if="searchQuery || selectedFilter !== 'all'" @click="resetFilters" class="nb-btn nb-btn-sky">
            Reset Filter
          </button>
          <button @click="openCreateModal" class="nb-btn nb-btn-primary">
            ＋ Tambah Monster Sekarang
          </button>
        </div>
      </div>
    </main>

    <!-- CREATE CUSTOM MONSTER MODAL -->
    <div v-if="isModalOpen" class="nb-modal-backdrop" @click.self="isModalOpen = false">
      <div class="nb-modal-box">
        <div class="nb-modal-header">
          <h2 class="nb-modal-title">✨ TAMBAH MONSTER BARU</h2>
          <button type="button" @click="isModalOpen = false" class="nb-modal-close">✕</button>
        </div>

        <form @submit.prevent="submitCustomCreate" class="nb-modal-form">
          <div class="nb-form-field">
            <label class="nb-field-label">Nama Monster:</label>
            <div class="nb-input-with-action">
              <input
                type="text"
                v-model="newMonsterName"
                placeholder="Contoh: Blastoise, Gloop..."
                class="nb-input nb-input-full"
                maxlength="20"
                autofocus
              />
              <button type="button" @click="randomizeName" class="nb-btn nb-btn-sky nb-btn-sm" title="Acak nama">
                🎲 Acak
              </button>
            </div>
          </div>

          <div class="nb-form-field">
            <label class="nb-field-label">Pilih Varian Warna:</label>
            <div class="nb-color-selector">
              <label
                v-for="c in ['blue', 'red', 'green']"
                :key="c"
                class="nb-color-option"
                :class="[{ selected: newMonsterColor === c }, 'color-option--' + c]"
              >
                <input
                  type="radio"
                  v-model="newMonsterColor"
                  :value="c"
                  class="nb-radio-hidden"
                />
                <img :src="'/images/' + c + '.png'" :alt="c" class="nb-color-preview-img" />
                <span class="nb-color-name">{{ c | properCase }}</span>
              </label>
            </div>
          </div>

          <div class="nb-modal-actions">
            <button type="button" @click="isModalOpen = false" class="nb-btn nb-btn-sky">
              Batal
            </button>
            <button type="submit" class="nb-btn nb-btn-primary">
              ✓ Simpan Monster
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- TOAST NOTIFICATIONS -->
    <div class="nb-toast-container">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="nb-toast"
        :class="'nb-toast-' + toast.type"
      >
        <span>{{ toast.icon }}</span>
        <span>{{ toast.message }}</span>
      </div>
    </div>
  </div>
</template>

<script>
function Crud({ id, color, name }) {
  this.id = id;
  this.color = color;
  this.name = name;
}

import CrudComponent from './components/Crud.vue';

export default {
  data() {
    return {
      cruds: [],
      mute: false,
      searchQuery: '',
      selectedFilter: 'all',
      sortOrder: 'newest',
      isModalOpen: false,
      newMonsterName: '',
      newMonsterColor: 'blue',
      toasts: []
    };
  },
  computed: {
    filteredCruds() {
      let result = [...this.cruds];

      // Filter by color
      if (this.selectedFilter !== 'all') {
        result = result.filter(item => item.color === this.selectedFilter);
      }

      // Filter by search query
      if (this.searchQuery.trim() !== '') {
        const q = this.searchQuery.toLowerCase().trim();
        result = result.filter(item => item.name.toLowerCase().includes(q));
      }

      // Sort
      if (this.sortOrder === 'newest') {
        result.sort((a, b) => b.id - a.id);
      } else if (this.sortOrder === 'oldest') {
        result.sort((a, b) => a.id - b.id);
      } else if (this.sortOrder === 'alpha') {
        result.sort((a, b) => a.name.localeCompare(b.name));
      }

      return result;
    }
  },
  methods: {
    showToast(message, type = 'success', icon = '⚡') {
      const id = Date.now() + Math.random();
      this.toasts.push({ id, message, type, icon });
      setTimeout(() => {
        this.toasts = this.toasts.filter(t => t.id !== id);
      }, 3000);
    },
    countByColor(color) {
      return this.cruds.filter(c => c.color === color).length;
    },
    resetFilters() {
      this.searchQuery = '';
      this.selectedFilter = 'all';
    },
    randomizeName() {
      const prefixes = ['Aqua', 'Nova', 'Zippy', 'Glub', 'Krono', 'Volt', 'Cosmo', 'Astro', 'Bloop'];
      const suffixes = ['blob', 'bot', 'tron', 'kin', 'zoid', 'ling', 'oid', 'ster'];
      const p = prefixes[Math.floor(Math.random() * prefixes.length)];
      const s = suffixes[Math.floor(Math.random() * suffixes.length)];
      this.newMonsterName = p + s;
    },
    openCreateModal() {
      this.randomizeName();
      this.newMonsterColor = 'blue';
      this.isModalOpen = true;
    },
    async submitCustomCreate() {
      this.mute = true;
      try {
        const payload = {
          name: this.newMonsterName.trim(),
          color: this.newMonsterColor
        };
        const { data } = await window.axios.post('/api/cruds', payload).catch(async () => {
          // If post doesn't exist on router, fall back to /api/cruds/create with params
          return await window.axios.get('/api/cruds/create', { params: payload });
        });
        this.cruds.push(new Crud(data));
        this.isModalOpen = false;
        this.showToast(`Monster "${data.name}" berhasil dibuat!`, 'success', '🎉');
      } catch (err) {
        console.error(err);
        this.showToast('Gagal membuat monster.', 'danger', '⚠️');
      } finally {
        this.mute = false;
      }
    },
    async createRandom() {
      this.mute = true;
      try {
        const { data } = await window.axios.get('/api/cruds/create');
        this.cruds.push(new Crud(data));
        this.showToast(`Monster acak "${data.name}" ditambahkan!`, 'success', '🎲');
      } catch (err) {
        console.error(err);
        this.showToast('Gagal menambahkan monster.', 'danger', '⚠️');
      } finally {
        this.mute = false;
      }
    },
    async read() {
      this.mute = true;
      try {
        const { data } = await window.axios.get('/api/cruds');
        this.cruds = data.map(item => new Crud(item));
      } catch (err) {
        console.error(err);
        this.showToast('Gagal memuat daftar monster.', 'danger', '⚠️');
      } finally {
        this.mute = false;
      }
    },
    async update(id, color) {
      this.mute = true;
      try {
        await window.axios.put(`/api/cruds/${id}`, { color });
        const target = this.cruds.find(item => item.id === id);
        if (target) {
          target.color = color;
          this.showToast(`Monster #${id} diubah ke ${color}!`, 'success', '🎨');
        }
      } catch (err) {
        console.error(err);
        this.showToast('Gagal mengubah warna monster.', 'danger', '⚠️');
      } finally {
        this.mute = false;
      }
    },
    async del(id) {
      this.mute = true;
      try {
        await window.axios.delete(`/api/cruds/${id}`);
        const idx = this.cruds.findIndex(item => item.id === id);
        if (idx !== -1) {
          const removed = this.cruds.splice(idx, 1)[0];
          this.showToast(`Monster "${removed.name}" dihapus!`, 'danger', '🗑️');
        }
      } catch (err) {
        console.error(err);
        this.showToast('Gagal menghapus monster.', 'danger', '⚠️');
      } finally {
        this.mute = false;
      }
    }
  },
  watch: {
    mute(val) {
      const el = document.getElementById('mute');
      if (el) {
        el.className = val ? 'on' : '';
      }
    }
  },
  components: {
    CrudComponent
  },
  filters: {
    properCase(string) {
      if (!string) return '';
      return string.charAt(0).toUpperCase() + string.slice(1);
    }
  },
  created() {
    this.read();
  }
};
</script>

<style scoped>
.nb-layout {
  max-width: 1200px;
  margin: 0 auto;
  padding: 24px 20px 80px;
  min-height: 100vh;
}

/* HEADER */
.nb-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 16px;
  background: var(--nb-white);
  border: var(--nb-border-lg);
  border-radius: var(--nb-radius);
  box-shadow: var(--nb-shadow-lg);
  padding: 16px 24px;
  margin-bottom: 24px;
}

.nb-brand {
  display: flex;
  align-items: center;
  gap: 14px;
}

.nb-logo-icon {
  width: 48px;
  height: 48px;
  background: var(--nb-blue-600);
  color: var(--nb-white);
  border: var(--nb-border);
  border-radius: var(--nb-radius-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.6rem;
  box-shadow: var(--nb-shadow-sm);
}

.nb-brand-text {
  display: flex;
  flex-direction: column;
}

.nb-title {
  font-family: var(--nb-font-heading);
  font-size: 1.7rem;
  font-weight: 900;
  margin: 0;
  line-height: 1.1;
  letter-spacing: -0.02em;
  color: var(--nb-ink);
}

.nb-subtitle {
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  color: var(--nb-blue-700);
}

.nb-header-actions {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

/* STATS BAR */
.nb-stats-bar {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

@media (max-width: 768px) {
  .nb-stats-bar {
    grid-template-columns: repeat(2, 1fr);
  }
}

.nb-stat-card {
  background: var(--nb-white);
  border: var(--nb-border);
  border-radius: var(--nb-radius-sm);
  box-shadow: var(--nb-shadow);
  padding: 14px 18px;
  cursor: pointer;
  transition: transform 0.15s ease, box-shadow 0.15s ease;
  user-select: none;
}

.nb-stat-card:hover {
  transform: translate(-1px, -2px);
  box-shadow: var(--nb-shadow-lg);
}

.nb-stat-card.active {
  background: var(--nb-blue-100);
  border-color: var(--nb-blue-800);
  box-shadow: 4px 4px 0px var(--nb-blue-800);
}

.nb-stat-label {
  display: block;
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 0.05em;
  color: #64748b;
  margin-bottom: 4px;
}

.nb-stat-value {
  font-family: var(--nb-font-heading);
  font-size: 1.8rem;
  font-weight: 900;
  line-height: 1;
  color: var(--nb-ink);
}

.nb-stat-blue .nb-stat-value { color: var(--nb-blue-600); }
.nb-stat-red .nb-stat-value { color: var(--nb-red); }
.nb-stat-green .nb-stat-value { color: var(--nb-green); }

/* TOOLBAR */
.nb-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 14px;
  background: var(--nb-white);
  border: var(--nb-border);
  border-radius: var(--nb-radius);
  box-shadow: var(--nb-shadow);
  padding: 14px 18px;
  margin-bottom: 28px;
}

.nb-search-box {
  position: relative;
  flex-grow: 1;
  min-width: 240px;
}

.nb-search-icon {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  pointer-events: none;
  font-size: 0.9rem;
}

.nb-search-input {
  width: 100%;
  font-family: var(--nb-font-sans);
  font-size: 0.9rem;
  font-weight: 600;
  padding: 8px 36px 8px 36px;
  border: var(--nb-border-sm);
  border-radius: var(--nb-radius-sm);
  background: var(--nb-blue-50);
  outline: none;
  box-shadow: inset 1px 1px 0px rgba(0,0,0,0.05);
}

.nb-search-input:focus {
  border-color: var(--nb-blue-600);
  background: #ffffff;
}

.nb-search-clear {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  font-weight: 800;
  color: #64748b;
}

.nb-filter-pills {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.nb-pill-btn {
  font-family: var(--nb-font-heading);
  font-size: 0.8rem;
  font-weight: 800;
  padding: 6px 12px;
  border: var(--nb-border-sm);
  border-radius: var(--nb-radius-pill);
  background: var(--nb-white);
  box-shadow: var(--nb-shadow-sm);
  cursor: pointer;
  transition: all 0.12s ease;
}

.nb-pill-btn:hover {
  transform: translate(1px, 1px);
  box-shadow: 1px 1px 0px var(--nb-ink);
}

.nb-pill-btn.active {
  background: var(--nb-ink);
  color: var(--nb-white);
  box-shadow: 0 0 0 transparent;
  transform: translate(2px, 2px);
}

.nb-pill-blue.active {
  background: var(--nb-blue-600);
  border-color: var(--nb-blue-900);
}

.nb-pill-red.active {
  background: var(--nb-red);
  border-color: #991b1b;
}

.nb-pill-green.active {
  background: var(--nb-green);
  border-color: #065f46;
}

.nb-sort-wrapper {
  margin-left: auto;
}

.nb-select-sm {
  padding: 6px 12px;
  font-size: 0.85rem;
}

/* GRID */
.nb-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 20px;
}

/* EMPTY STATE */
.nb-empty-state {
  background: var(--nb-white);
  border: var(--nb-border-lg);
  border-radius: var(--nb-radius);
  box-shadow: var(--nb-shadow-lg);
  padding: 48px 24px;
  text-align: center;
  max-width: 500px;
  margin: 40px auto;
}

.nb-empty-icon {
  font-size: 4rem;
  margin-bottom: 12px;
}

.nb-empty-title {
  font-family: var(--nb-font-heading);
  font-size: 1.5rem;
  font-weight: 900;
  margin: 0 0 8px;
}

.nb-empty-desc {
  font-size: 0.95rem;
  color: #475569;
  margin: 0 0 20px;
}

.nb-empty-actions {
  display: flex;
  justify-content: center;
  gap: 12px;
  flex-wrap: wrap;
}

/* MODAL */
.nb-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(4px);
  z-index: 10001;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.nb-modal-box {
  background: var(--nb-white);
  border: var(--nb-border-lg);
  border-radius: var(--nb-radius);
  box-shadow: 10px 10px 0px var(--nb-ink);
  width: 100%;
  max-width: 480px;
  padding: 24px;
  animation: modalPop 0.2s cubic-bezier(0.18, 0.89, 0.32, 1.28);
}

@keyframes modalPop {
  0% { transform: scale(0.9) translateY(20px); opacity: 0; }
  100% { transform: scale(1) translateY(0); opacity: 1; }
}

.nb-modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 2px solid var(--nb-ink);
  padding-bottom: 12px;
  margin-bottom: 18px;
}

.nb-modal-title {
  font-family: var(--nb-font-heading);
  font-size: 1.25rem;
  font-weight: 900;
  margin: 0;
  color: var(--nb-blue-700);
}

.nb-modal-close {
  background: none;
  border: var(--nb-border-sm);
  border-radius: var(--nb-radius-sm);
  font-weight: 900;
  padding: 4px 8px;
  cursor: pointer;
  box-shadow: 2px 2px 0px var(--nb-ink);
}

.nb-modal-close:hover {
  background: #fee2e2;
  color: #b91c1c;
}

.nb-form-field {
  margin-bottom: 18px;
}

.nb-field-label {
  display: block;
  font-family: var(--nb-font-heading);
  font-size: 0.85rem;
  font-weight: 800;
  margin-bottom: 6px;
}

.nb-input-with-action {
  display: flex;
  gap: 8px;
}

.nb-input-full {
  flex-grow: 1;
}

.nb-color-selector {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
}

.nb-color-option {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  padding: 10px 6px;
  border: var(--nb-border-sm);
  border-radius: var(--nb-radius-sm);
  background: var(--nb-blue-50);
  box-shadow: 2px 2px 0px var(--nb-ink);
  cursor: pointer;
  transition: all 0.12s ease;
  user-select: none;
}

.nb-color-option:hover {
  transform: translate(-1px, -2px);
  box-shadow: 4px 4px 0px var(--nb-ink);
}

.nb-color-option.selected {
  background: var(--nb-white);
  border-width: 3px;
  box-shadow: 4px 4px 0px var(--nb-ink);
  transform: translate(-1px, -1px);
}

.color-option--blue.selected { border-color: var(--nb-blue-600); }
.color-option--red.selected { border-color: var(--nb-red); }
.color-option--green.selected { border-color: var(--nb-green); }

.nb-radio-hidden {
  display: none;
}

.nb-color-preview-img {
  width: 50px;
  height: 50px;
  object-fit: contain;
}

.nb-color-name {
  font-family: var(--nb-font-heading);
  font-size: 0.8rem;
  font-weight: 800;
}

.nb-modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  border-top: 2px dashed var(--nb-blue-200);
  padding-top: 16px;
  margin-top: 12px;
}
</style>
