<template>
  <Layout>
    <div class="products-container">
      <section class="hero-card">
        <div class="hero-copy">
          <p class="eyebrow">Catalog Studio</p>
          <h1>Products</h1>
          <p class="hero-text">
            Manage the Glamour collection with cleaner product cards, quick stock visibility,
            and a storefront-style browsing layout.
          </p>
        </div>

        <div class="hero-stats">
          <div class="stat-card">
            <span class="stat-label">Items</span>
            <strong>{{ products.total ?? products.data.length }}</strong>
          </div>
          <div class="stat-card">
            <span class="stat-label">Low Stock</span>
            <strong>{{ lowStockCount }}</strong>
          </div>
          <Link class="btn btn-primary" href="/products/create">Add Product</Link>
        </div>
      </section>

      <section class="section-head">
        <div>
          <p class="section-kicker">Inventory Overview</p>
          <h2>Browse the current range</h2>
        </div>
        <div class="summary-chip">
          <span class="dot"></span>
          {{ inStockCount }} ready for sale
        </div>
      </section>

      <div v-if="products.data.length" class="products-grid">
        <Link
          v-for="product in products.data"
          :key="product.id"
          :href="`/products/${product.id}`"
          class="product-card"
        >
          <div class="image-wrap">
            <img
              v-if="product.primary_image?.path"
              :alt="product.name"
              :src="`/storage/${product.primary_image.path}`"
            />
            <div v-else class="placeholder">
              <span>Beauty Preview</span>
            </div>
            <span :class="['stock-pill', stockClass(product.quantity)]">
              {{ stockLabel(product.quantity) }}
            </span>
          </div>

          <div class="card-body">
            <div class="card-topline">
              <span class="sku">SKU {{ product.sku }}</span>
              <span class="category-chip">{{ product.category_id || 'Uncategorized' }}</span>
            </div>

            <h3>{{ product.name }}</h3>
            <p>{{ product.description || 'No description provided yet for this product.' }}</p>

            <div class="meta-row">
              <div>
                <span class="meta-label">Price</span>
                <strong>PHP {{ money(product.price) }}</strong>
              </div>
              <div class="meta-right">
                <span class="meta-label">Stock</span>
                <strong>{{ product.quantity }}</strong>
              </div>
            </div>
          </div>
        </Link>
      </div>

      <div v-else class="empty-state">
        <div class="empty-orb"></div>
        <p class="empty-label">No products yet</p>
        <p class="empty-text">
          Start the catalog with your first beauty product and upload a few polished images.
        </p>
        <Link class="btn btn-primary" href="/products/create">Create First Product</Link>
      </div>

      <div v-if="hasPagination" class="pagination">
        <Link
          v-for="link in products.links"
          :key="`${link.label}-${link.url}`"
          :class="['page-link', { active: link.active, disabled: !link.url }]"
          :href="link.url || '#'"
          v-html="link.label"
        />
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Layout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  products: {
    type: Object,
    required: true,
  },
})

const money = (value) => Number(value || 0).toFixed(2)

const lowStockCount = computed(
  () => props.products.data.filter((product) => product.quantity > 0 && product.quantity <= 5).length
)

const inStockCount = computed(
  () => props.products.data.filter((product) => product.quantity > 0).length
)

const hasPagination = computed(
  () => Array.isArray(props.products.links) && props.products.links.length > 3
)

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
</script>

<style scoped>
.products-container {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.hero-card {
  display: grid;
  grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
  gap: 20px;
  padding: 28px;
  border-radius: 24px;
  background:
    radial-gradient(circle at top left, rgba(255, 255, 255, 0.9), transparent 36%),
    linear-gradient(135deg, #8a3f55, #c2748a 55%, #e5bf8e);
  color: #fff;
  box-shadow: 0 22px 44px rgba(138, 63, 85, 0.18);
}

.eyebrow,
.section-kicker,
.stat-label,
.meta-label,
.sku {
  text-transform: uppercase;
  letter-spacing: 0.16em;
  font-size: 11px;
}

.eyebrow {
  opacity: 0.8;
  margin-bottom: 10px;
}

.hero-copy h1 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 46px;
  line-height: 0.95;
  margin: 0;
}

.hero-text {
  max-width: 560px;
  margin-top: 14px;
  font-size: 15px;
  line-height: 1.8;
  color: rgba(255, 255, 255, 0.85);
}

.hero-stats {
  display: grid;
  gap: 12px;
  align-content: start;
}

.stat-card {
  padding: 16px 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.14);
  border: 1px solid rgba(255, 255, 255, 0.24);
  backdrop-filter: blur(10px);
}

.stat-card strong {
  display: block;
  margin-top: 6px;
  font-size: 28px;
}

.section-head {
  display: flex;
  align-items: end;
  justify-content: space-between;
  gap: 16px;
}

.section-kicker {
  color: var(--rose-dark);
  margin-bottom: 6px;
}

.section-head h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 31px;
  margin: 0;
  color: var(--charcoal);
}

.summary-chip {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 999px;
  color: var(--muted);
  box-shadow: var(--shadow);
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: var(--gold);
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
  transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
}

.btn:hover,
.product-card:hover {
  transform: translateY(-2px);
}

.btn-primary {
  background: #fff;
  color: var(--rose-dark);
  box-shadow: 0 14px 28px rgba(98, 27, 50, 0.16);
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 22px;
}

.product-card {
  background: #fff;
  border: 1px solid rgba(194, 116, 138, 0.15);
  border-radius: 22px;
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  box-shadow: 0 20px 36px rgba(194, 116, 138, 0.08);
  transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.product-card:hover {
  box-shadow: 0 24px 42px rgba(194, 116, 138, 0.14);
}

.image-wrap {
  position: relative;
  height: 228px;
  background: linear-gradient(145deg, #faecef, #fdf6f0 60%, #f5e2c5);
}

.image-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.placeholder {
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--rose-dark);
  font-size: 14px;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.stock-pill {
  position: absolute;
  top: 16px;
  right: 16px;
  padding: 8px 12px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  backdrop-filter: blur(10px);
}

.stock-pill.ready {
  background: rgba(255, 255, 255, 0.85);
  color: #1c6b48;
}

.stock-pill.low {
  background: rgba(255, 244, 214, 0.92);
  color: #9a6a00;
}

.stock-pill.out {
  background: rgba(92, 39, 33, 0.82);
  color: #fff3f1;
}

.card-body {
  padding: 18px;
}

.card-topline {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  color: var(--muted);
}

.sku {
  color: var(--muted);
}

.category-chip {
  padding: 6px 10px;
  border-radius: 999px;
  background: var(--rose-light);
  color: var(--rose-dark);
  font-size: 12px;
  font-weight: 600;
}

.card-body h3 {
  margin: 12px 0 8px;
  font-size: 22px;
  font-family: 'Cormorant Garamond', serif;
  color: var(--charcoal);
}

.card-body p {
  color: var(--muted);
  font-size: 13px;
  line-height: 1.7;
  min-height: 66px;
}

.meta-row {
  margin-top: 18px;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
  padding-top: 14px;
  border-top: 1px solid var(--border);
}

.meta-row strong {
  display: block;
  margin-top: 4px;
  font-size: 17px;
}

.meta-right {
  text-align: right;
}

.empty-state {
  display: grid;
  justify-items: center;
  gap: 10px;
  padding: 50px 24px;
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 24px;
  text-align: center;
}

.empty-orb {
  width: 96px;
  height: 96px;
  border-radius: 50%;
  background: radial-gradient(circle at 30% 30%, #fff, #f4dde4 52%, #e5bf8e);
  box-shadow: inset 0 0 0 10px rgba(255, 255, 255, 0.75);
}

.empty-label {
  font-family: 'Cormorant Garamond', serif;
  font-size: 30px;
  color: var(--rose-dark);
}

.empty-text {
  max-width: 440px;
  color: var(--muted);
  line-height: 1.8;
}

.pagination {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.page-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 42px;
  height: 42px;
  padding: 0 14px;
  border-radius: 999px;
  background: #fff;
  border: 1px solid var(--border);
  color: var(--charcoal);
  text-decoration: none;
}

.page-link.active {
  background: var(--rose);
  color: #fff;
  border-color: var(--rose);
}

.page-link.disabled {
  pointer-events: none;
  opacity: 0.45;
}

@media (max-width: 900px) {
  .hero-card {
    grid-template-columns: 1fr;
  }

  .section-head {
    align-items: start;
    flex-direction: column;
  }
}

@media (max-width: 640px) {
  .hero-card,
  .empty-state {
    padding: 22px;
  }

  .hero-copy h1 {
    font-size: 38px;
  }

  .products-grid {
    grid-template-columns: 1fr;
  }

  .meta-row {
    grid-template-columns: 1fr 1fr;
  }
}
</style>
