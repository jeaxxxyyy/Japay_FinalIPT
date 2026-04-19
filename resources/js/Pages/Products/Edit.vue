<template>
  <Layout>
    <div class="form-container">
      <section class="intro-card">
        <div>
          <p class="eyebrow">Catalog Care</p>
          <h1>Edit Product</h1>
          <p class="intro-text">
            Refine pricing, inventory, copy, and visuals for <strong>{{ product.name }}</strong>
            without leaving the product workspace.
          </p>
        </div>
        <Link :href="`/products/${product.id}`" class="btn btn-outline">View Product</Link>
      </section>

      <form class="editor-shell" @submit.prevent="submitForm">
        <section class="card main-card">
          <div class="section-head">
            <div>
              <p class="section-kicker">Product Story</p>
              <h2>Update details</h2>
            </div>
            <span class="helper-chip">SKU {{ product.sku }}</span>
          </div>

          <label class="field">
            <span>Product Name</span>
            <input v-model="form.name" type="text" />
            <small v-if="form.errors.name" class="error">{{ form.errors.name }}</small>
          </label>

          <label class="field">
            <span>Description</span>
            <textarea v-model="form.description" rows="5"></textarea>
            <small v-if="form.errors.description" class="error">{{ form.errors.description }}</small>
          </label>

          <div class="grid">
            <label class="field">
              <span>Price</span>
              <input v-model="form.price" min="0" step="0.01" type="number" />
              <small v-if="form.errors.price" class="error">{{ form.errors.price }}</small>
            </label>

            <label class="field">
              <span>Quantity</span>
              <input v-model="form.quantity" min="0" type="number" />
              <small v-if="form.errors.quantity" class="error">{{ form.errors.quantity }}</small>
            </label>
          </div>

          <div class="grid">
            <label class="field">
              <span>SKU</span>
              <input v-model="form.sku" type="text" />
              <small v-if="form.errors.sku" class="error">{{ form.errors.sku }}</small>
            </label>

            <label class="field">
              <span>Category ID</span>
              <input v-model="form.category_id" min="0" placeholder="Optional" type="number" />
              <small v-if="form.errors.category_id" class="error">{{ form.errors.category_id }}</small>
            </label>
          </div>
        </section>

        <aside class="side-stack">
          <section class="card side-card">
            <div class="section-head compact">
              <div>
                <p class="section-kicker">Gallery</p>
                <h2>Current imagery</h2>
              </div>
            </div>

            <div v-if="product.images?.length" class="existing-images">
              <div v-for="image in product.images" :key="image.id" class="image-card">
                <img :alt="image.alt_text || product.name" :src="`/storage/${image.path}`" />
                <div class="image-meta">
                  <span :class="['image-badge', image.is_primary ? 'primary' : 'secondary']">
                    {{ image.is_primary ? 'Primary image' : 'Gallery image' }}
                  </span>
                </div>
                <div class="image-actions">
                  <button
                    v-if="!image.is_primary"
                    class="btn btn-outline small"
                    type="button"
                    @click="setPrimaryImage(image)"
                  >
                    Set Primary
                  </button>
                  <button class="btn btn-danger small" type="button" @click="deleteImage(image)">
                    Delete
                  </button>
                </div>
              </div>
            </div>

            <div v-else class="empty-gallery">
              No images yet. Add a few polished shots to improve the catalog view.
            </div>

            <label class="upload-zone">
              <input multiple accept="image/*" type="file" @change="handleFileSelect" />
              <strong>Add more product images</strong>
              <span>Choose fresh imagery for the gallery and primary card view.</span>
            </label>

            <div v-if="imagePreviews.length" class="preview-grid">
              <img
                v-for="(src, index) in imagePreviews"
                :key="src"
                :alt="`Preview ${index + 1}`"
                :src="src"
              />
            </div>
          </section>

          <section class="card side-card summary-card">
            <p class="section-kicker">Snapshot</p>
            <div class="summary-row">
              <span>Current price</span>
              <strong>PHP {{ money(form.price) }}</strong>
            </div>
            <div class="summary-row">
              <span>Inventory</span>
              <strong>{{ form.quantity || 0 }} units</strong>
            </div>
            <div class="summary-row">
              <span>Live images</span>
              <strong>{{ product.images?.length || 0 }}</strong>
            </div>
            <div class="summary-row">
              <span>New uploads</span>
              <strong>{{ form.images.length }}</strong>
            </div>
          </section>
        </aside>

        <div class="actions">
          <button class="btn btn-primary" :disabled="form.processing" type="submit">
            {{ form.processing ? 'Saving...' : 'Update Product' }}
          </button>
          <Link :href="`/products/${product.id}`" class="btn btn-outline">Cancel</Link>
        </div>
      </form>
    </div>
  </Layout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import Layout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
})

const form = useForm({
  name: props.product.name,
  description: props.product.description ?? '',
  price: props.product.price,
  quantity: props.product.quantity,
  sku: props.product.sku,
  category_id: props.product.category_id ?? '',
  images: [],
})

const imagePreviews = computed(() =>
  form.images.map((file) => URL.createObjectURL(file))
)

const handleFileSelect = (event) => {
  form.images = Array.from(event.target.files || [])
}

const deleteImage = (image) => {
  if (confirm('Delete this image?')) {
    router.delete(`/products/${image.id}/image`)
  }
}

const setPrimaryImage = (image) => {
  router.put(`/products/${image.id}/primary`)
}

const submitForm = () => {
  form
    .transform((data) => ({
      ...data,
      _method: 'put',
      category_id: data.category_id === '' ? null : data.category_id,
    }))
    .post(`/products/${props.product.id}`, {
      forceFormData: true,
      onFinish: () => form.transform((data) => data),
    })
}

const money = (value) => Number(value || 0).toFixed(2)
</script>

<style scoped>
.form-container {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.intro-card,
.card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 24px;
  box-shadow: var(--shadow);
}

.intro-card {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  align-items: start;
  padding: 28px;
  background:
    radial-gradient(circle at top right, rgba(229, 191, 142, 0.32), transparent 24%),
    linear-gradient(180deg, #fff, #fffaf7);
}

.eyebrow,
.section-kicker {
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.16em;
  color: var(--rose-dark);
}

h1,
h2 {
  font-family: 'Cormorant Garamond', serif;
  color: var(--charcoal);
}

h1 {
  margin: 8px 0 0;
  font-size: 42px;
}

h2 {
  margin: 6px 0 0;
  font-size: 28px;
}

.intro-text {
  max-width: 640px;
  margin-top: 14px;
  color: var(--muted);
  line-height: 1.8;
}

.editor-shell {
  display: grid;
  grid-template-columns: minmax(0, 1.7fr) minmax(300px, 0.95fr);
  gap: 20px;
}

.main-card,
.side-card {
  display: flex;
  flex-direction: column;
  gap: 18px;
  padding: 24px;
}

.side-stack {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.section-head {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  align-items: start;
}

.section-head.compact {
  margin-bottom: 2px;
}

.helper-chip {
  padding: 8px 12px;
  border-radius: 999px;
  background: var(--surface);
  color: var(--muted);
  font-size: 12px;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-size: 13px;
  color: var(--charcoal);
}

.field span {
  font-weight: 600;
}

input,
textarea {
  border: 1px solid rgba(194, 116, 138, 0.22);
  border-radius: 14px;
  padding: 12px 14px;
  background: #fffdfb;
  font: inherit;
  transition: border-color 0.18s ease, box-shadow 0.18s ease;
}

input:focus,
textarea:focus {
  outline: none;
  border-color: var(--rose);
  box-shadow: 0 0 0 4px rgba(194, 116, 138, 0.12);
}

.grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.empty-gallery {
  padding: 18px;
  border-radius: 18px;
  background: var(--surface);
  color: var(--muted);
  line-height: 1.7;
}

.existing-images,
.preview-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
  gap: 12px;
}

.image-card {
  display: flex;
  flex-direction: column;
  gap: 8px;
  padding: 10px;
  border-radius: 18px;
  background: #fffaf7;
  border: 1px solid rgba(194, 116, 138, 0.14);
}

.image-card img,
.preview-grid img {
  width: 100%;
  height: 140px;
  object-fit: cover;
  border-radius: 14px;
}

.image-meta {
  display: flex;
}

.image-badge {
  display: inline-flex;
  align-items: center;
  padding: 6px 10px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.image-badge.primary {
  background: var(--rose-light);
  color: var(--rose-dark);
}

.image-badge.secondary {
  background: #f4efe9;
  color: var(--muted);
}

.upload-zone {
  position: relative;
  display: grid;
  gap: 8px;
  justify-items: center;
  padding: 28px 18px;
  border-radius: 20px;
  border: 1px dashed rgba(194, 116, 138, 0.38);
  background: linear-gradient(180deg, #fffdfb, #fdf6f0);
  text-align: center;
  cursor: pointer;
}

.upload-zone input {
  position: absolute;
  inset: 0;
  opacity: 0;
  cursor: pointer;
}

.upload-zone strong {
  font-size: 15px;
  color: var(--rose-dark);
}

.upload-zone span {
  color: var(--muted);
  line-height: 1.6;
}

.image-actions,
.actions {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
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
  font-size: 13px;
  font-weight: 600;
  transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.btn-primary {
  background: var(--rose);
  color: #fff;
  box-shadow: 0 14px 28px rgba(194, 116, 138, 0.16);
}

.btn-outline {
  border: 1px solid var(--border);
  color: var(--charcoal);
  background: #fff;
}

.btn-danger {
  background: #c0392b;
  color: #fff;
}

.btn.small {
  min-height: 38px;
  padding: 0 14px;
}

.summary-card {
  background:
    radial-gradient(circle at top right, rgba(244, 221, 228, 0.8), transparent 34%),
    linear-gradient(180deg, #fff, #fffaf7);
}

.summary-row {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding: 14px 0;
  border-bottom: 1px solid var(--border);
  color: var(--muted);
}

.summary-row:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.summary-row strong {
  color: var(--charcoal);
}

.error {
  color: #b42318;
  font-size: 12px;
}

.actions {
  grid-column: 1 / -1;
}

.btn:disabled {
  opacity: 0.7;
  cursor: wait;
}

@media (max-width: 960px) {
  .editor-shell {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 720px) {
  .intro-card {
    flex-direction: column;
  }

  .grid {
    grid-template-columns: 1fr;
  }

  .actions {
    flex-direction: column;
  }
}
</style>
