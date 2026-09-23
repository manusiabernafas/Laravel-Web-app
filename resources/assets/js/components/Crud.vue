<template>
  <div class="nb-card" :class="'nb-card--' + color">
    <div class="nb-card-header">
      <div class="nb-badge nb-badge-id">#{{ String(id).padStart(3, '0') }}</div>
      <div class="nb-badge" :class="'nb-badge-' + color">
        <span class="color-dot" :class="'dot-' + color"></span>
        {{ color | properCase }}
      </div>
    </div>

    <div class="nb-card-body">
      <div class="nb-avatar-wrapper">
        <img :src="image" :alt="name" class="nb-avatar-img" />
      </div>

      <div class="nb-card-details">
        <span class="nb-label">NAMA MONSTER</span>
        <h3 class="nb-monster-name" :title="name">{{ name | properCase }}</h3>

        <div class="nb-form-group">
          <label class="nb-control-label">Ubah Varian Warna:</label>
          <div class="nb-select-wrapper">
            <select :value="color" @change="update" class="nb-select">
              <option
                v-for="col in availableColors"
                :value="col"
                :key="col"
              >
                {{ col | properCase }}
              </option>
            </select>
            <span class="nb-select-arrow">▼</span>
          </div>
        </div>
      </div>
    </div>

    <div class="nb-card-footer">
      <template v-if="!confirmDelete">
        <button type="button" @click="confirmDelete = true" class="nb-btn nb-btn-danger nb-btn-sm nb-btn-full">
          <span>🗑️</span> Hapus
        </button>
      </template>
      <template v-else>
        <div class="nb-confirm-group">
          <button type="button" @click="del" class="nb-btn nb-btn-danger nb-btn-sm">
            ✓ Yakin?
          </button>
          <button type="button" @click="confirmDelete = false" class="nb-btn nb-btn-sky nb-btn-sm">
            ✕ Batal
          </button>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    id: {
      type: [Number, String],
      required: true
    },
    color: {
      type: String,
      default: 'blue'
    },
    name: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      availableColors: ['blue', 'red', 'green'],
      confirmDelete: false
    };
  },
  computed: {
    image() {
      return `/images/${this.color}.png`;
    }
  },
  methods: {
    update(e) {
      this.$emit('update', this.id, e.target.value);
    },
    del() {
      this.$emit('delete', this.id);
      this.confirmDelete = false;
    }
  },
  filters: {
    properCase(string) {
      if (!string) return '';
      return string.charAt(0).toUpperCase() + string.slice(1);
    }
  }
};
</script>

<style scoped>
.nb-card {
  position: relative;
  display: flex;
  flex-direction: column;
  background: var(--nb-white);
  border: var(--nb-border);
  border-radius: var(--nb-radius);
  box-shadow: var(--nb-shadow-lg);
  padding: 16px;
  transition: transform 0.15s ease, box-shadow 0.15s ease;
  overflow: hidden;
}

.nb-card:hover {
  transform: translate(-2px, -3px);
  box-shadow: 8px 8px 0px var(--nb-ink);
}

.nb-card--blue {
  border-top: 8px solid var(--nb-blue-600);
}
.nb-card--red {
  border-top: 8px solid var(--nb-red);
}
.nb-card--green {
  border-top: 8px solid var(--nb-green);
}

.nb-card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}

.nb-badge-id {
  background: var(--nb-blue-900);
  color: var(--nb-white);
  font-family: var(--nb-font-heading);
}

.color-dot {
  display: inline-block;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  border: 1px solid var(--nb-ink);
}
.dot-blue { background-color: var(--nb-blue-500); }
.dot-red { background-color: var(--nb-red); }
.dot-green { background-color: var(--nb-green); }

.nb-card-body {
  display: flex;
  gap: 16px;
  align-items: center;
  margin-bottom: 16px;
}

.nb-avatar-wrapper {
  flex-shrink: 0;
  width: 90px;
  height: 90px;
  background-color: var(--nb-blue-50);
  border: var(--nb-border-sm);
  border-radius: var(--nb-radius-sm);
  box-shadow: var(--nb-shadow-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 6px;
  overflow: hidden;
  transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.nb-card:hover .nb-avatar-wrapper {
  transform: rotate(-3deg) scale(1.05);
}

.nb-avatar-img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain;
}

.nb-card-details {
  flex-grow: 1;
  min-width: 0;
}

.nb-label {
  display: block;
  font-size: 0.68rem;
  font-weight: 800;
  color: var(--nb-blue-800);
  letter-spacing: 0.08em;
  margin-bottom: 2px;
}

.nb-monster-name {
  margin: 0 0 10px 0;
  font-family: var(--nb-font-heading);
  font-size: 1.3rem;
  font-weight: 900;
  color: var(--nb-ink);
  line-height: 1.2;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.nb-form-group {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.nb-control-label {
  font-size: 0.72rem;
  font-weight: 700;
  color: #475569;
}

.nb-select-wrapper {
  position: relative;
  width: 100%;
}

.nb-select {
  width: 100%;
  appearance: none;
  -webkit-appearance: none;
  background-color: var(--nb-blue-50);
  padding: 8px 32px 8px 12px;
  font-size: 0.85rem;
  font-weight: 700;
  cursor: pointer;
}

.nb-select-arrow {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  pointer-events: none;
  font-size: 0.7rem;
  color: var(--nb-ink);
}

.nb-card-footer {
  border-top: 2px dashed var(--nb-blue-200);
  padding-top: 12px;
}

.nb-btn-full {
  width: 100%;
}

.nb-confirm-group {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px;
}
</style>
