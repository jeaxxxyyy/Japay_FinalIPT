<template>
  <Layout>
    <div class="product-container">
      <section class="hero-panel">
        <div class="hero-copy">
          <p class="eyebrow">Product Profile</p>
          <h1>{{ product.name }}</h1>
          <p class="hero-text">{{ product.description || 'No description provided.' }}</p>
          <div class="hero-tags">
            <span class="tag">SKU {{ product.sku }}</span>
            <span class="tag">{{ product.category_id || 'Uncategorized' }}</span>
            <span :class="['tag', stockClass(product.quantity)]">{{ stockLabel(product.quantity) }}</span>
          </div>
        </div>

        <div class="actions">
          <Link :href="`/products/${product.id}/edit`" class="btn btn-outline">Edit</Link>
          <button class="btn btn-danger" type="button" @click="deleteProduct">Delete</button>
        </div>
      </section>

      <div class="content-grid">
        <section class="gallery-card">
          <div class="feature-frame">
            <img
              v-if="product.primary_image?.path"
              :alt="product.name"
              :src="`/storage/${product.primary_image.path}`"
              class="hero-image"
            />
            <div v-else class="hero-placeholder">No primary image</div>
          </div>

          <div v-if="product.images?.length" class="thumb-grid">
            <div v-for="image in product.images" :key="image.id" class="thumb-card">
              <img :alt="image.alt_text || product.name" :src="`/storage/${image.path}`" />
              <span :class="['thumb-pill', image.is_primary ? 'primary' : 'secondary']">
                {{ image.is_primary ? 'Primary' : 'Gallery' }}
              </span>
            </div>
          </div>
        </section>

        <aside class="details-stack">
          <section class="details-card standout">
            <p class="section-kicker">Commercial Snapshot</p>
            <div class="price-line">PHP {{ money(product.price) }}</div>
            <p class="supporting-copy">
              Inventory and presentation details for this catalog item are shown below.
            </p>
          </section>

          <section class="details-card">
            <div class="detail-row">
              <span>Stock</span>
              <strong>{{ product.quantity }} units</strong>
            </div>
            <div class="detail-row">
              <span>SKU</span>
              <strong>{{ product.sku }}</strong>
            </div>
            <div class="detail-row">
              <span>Category ID</span>
              <strong>{{ product.category_id || 'N/A' }}</strong>
            </div>
            <div class="detail-row">
              <span>Created</span>
              <strong>{{ formatDate(product.created_at) }}</strong>
            </div>
            <div class="detail-row">
              <span>Updated</span>
              <strong>{{ formatDate(product.updated_at) }}</strong>
            </div>
          </section>
        </aside>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import Layout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
})

const money = (value) => Number(value || 0).toFixed(2)
const formatDate = (value) => new Date(value).toLocaleString()

const stockClass = (quantity) => {
  if (quantity <= 0) return 'out'
  if (quantity <= 5) return 'low'
  return 'ready'
}

const stockLabel = (quantity) => {
  if (quantity <= 0) return 'Out of stock'
  if (quantity <= 5) return 'Low stock'
  return 'Available'
}

const deleteProduct = () => {
  if (confirm('Are you sure you want to delete this product?')) {
    router.delete(`/products/${props.product.id}`)
  }
}
</script>

<style scoped>
.product-container {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.hero-panel {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 20px;
  padding: 28px;
  border-radius: 26px;
  background:
    radial-gradient(circle at top left, rgba(255, 255, 255, 0.9), transparent 30%),
    linear-gradient(135deg, #8a3f55, #c2748a 56%, #e5bf8e);
  color: #fff;
  box-shadow: 0 22px 44px rgba(138, 63, 85, 0.18);
}

h1 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 46px;
  line-height: 0.95;
  margin: 8px 0 0;
}

.eyebrow,
.section-kicker {
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.16em;
}

.hero-text {
  max-width: 620px;
  margin-top: 14px;
  color: rgba(255, 255, 255, 0.84);
  line-height: 1.8;
}

.hero-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 16px;
}

.tag,
.thumb-pill {
  display: inline-flex;
  align-items: center;
  padding: 8px 12px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.tag {
  background: rgba(255, 255, 255, 0.14);
  color: #fff;
  border: 1px solid rgba(255, 255, 255, 0.18);
}

.tag.ready {
  background: rgba(232, 250, 238, 0.2);
}

.tag.low {
  background: rgba(255, 245, 204, 0.22);
}

.tag.out {
  background: rgba(77, 21, 21, 0.34);
}

.actions {
  display: flex;
  gap: 10px;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 46px;
  padding: 0 18px;
  border-radius: 999px;
  text-decoration: none;
  border: none;
  cursor: pointer;
  font-weight: 600;
}

.btn-outline {
  border: 1px solid rgba(255, 255, 255, 0.25);
  color: #fff;
  background: rgba(255, 255, 255, 0.08);
}

.btn-danger {
  background: #c0392b;
  color: #fff;
}

.content-grid {
  display: grid;
  grid-template-columns: minmax(0, 1.7fr) minmax(280px, 0.9fr);
  gap: 20px;
}

.gallery-card,
.details-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 24px;
  padding: 22px;
  box-shadow: var(--shadow);
}

.feature-frame {
  padding: 14px;
  border-radius: 22px;
  background: linear-gradient(145deg, #faecef, #fdf6f0 60%, #f5e2c5);
}

.hero-image,
.hero-placeholder {
  width: 100%;
  height: 420px;
  border-radius: 16px;
  object-fit: cover;
  background: var(--cream);
}

.hero-placeholder {
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--muted);
}

.thumb-grid {
  margin-top: 16px;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
  gap: 12px;
}

.thumb-card {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.thumb-card img {
  width: 100%;
  height: 120px;
  border-radius: 14px;
  object-fit: cover;
}

.thumb-pill.primary {
  background: var(--rose-light);
  color: var(--rose-dark);
}

.thumb-pill.secondary {
  background: #f4efe9;
  color: var(--muted);
}

.details-stack {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.details-card.standout {
  background:
    radial-gradient(circle at top right, rgba(244, 221, 228, 0.8), transparent 34%),
    linear-gradient(180deg, #fff, #fffaf7);
}

.price-line {
  margin-top: 10px;
  font-family: 'Cormorant Garamond', serif;
  font-size: 42px;
  color: var(--rose-dark);
}

.supporting-copy {
  margin-top: 8px;
  color: var(--muted);
  line-height: 1.7;
}

.details-card {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  border-bottom: 1px solid var(--border);
  padding-bottom: 12px;
  color: var(--muted);
}

.detail-row:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.detail-row strong {
  color: var(--charcoal);
  text-align: right;
}

@media (max-width: 900px) {
  .content-grid {
    grid-template-columns: 1fr;
  }

  .hero-panel {
    flex-direction: column;
  }
}
</style>
