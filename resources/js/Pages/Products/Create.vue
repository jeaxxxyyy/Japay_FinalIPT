<template>
  <Layout>
    <div class="form-container">
      <section class="intro-card">
        <div>
          <p class="eyebrow">Catalog Entry</p>
          <h1>Create Product</h1>
          <p class="intro-text">
            Add a new item to the Glamour collection with polished copy, clean inventory details,
            and imagery ready for the catalog.
          </p>
        </div>
        <Link class="btn btn-outline" href="/products">Back to Products</Link>
      </section>

      <form class="editor-shell" @submit.prevent="submitForm">
        <section class="card main-card">
          <div class="section-head">
            <div>
              <p class="section-kicker">Product Story</p>
              <h2>Core details</h2>
            </div>
            <span class="helper-chip">Required fields marked by validation</span>
          </div>

          <label class="field">
            <span>Product Name</span>
            <input v-model="form.name" placeholder="Radiant Skin Tint" type="text" />
            <small v-if="form.errors.name" class="error">{{ form.errors.name }}</small>
          </label>

          <label class="field">
            <span>Description</span>
            <textarea
              v-model="form.description"
              placeholder="Describe finish, key ingredients, shade story, and who this product is for."
              rows="5"
            ></textarea>
            <small v-if="form.errors.description" class="error">{{ form.errors.description }}</small>
          </label>

          <div class="grid">
            <label class="field">
              <span>Price</span>
              <input v-model="form.price" min="0" placeholder="0.00" step="0.01" type="number" />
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
              <input v-model="form.sku" placeholder="GLAM-001" type="text" />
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
                <p class="section-kicker">Media</p>
                <h2>Product images</h2>
              </div>
            </div>

            <label class="upload-zone">
              <input multiple accept="image/*" type="file" @change="handleFileSelect" />
              <strong>Drop images here or browse</strong>
              <span>Upload JPG, PNG, GIF, or WebP files up to 4MB each.</span>
            </label>
            <small v-if="form.errors.images" class="error">{{ form.errors.images }}</small>
            <small v-if="form.errors['images.0']" class="error">{{ form.errors['images.0'] }}</small>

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
              <span>Stock plan</span>
              <strong>{{ form.quantity || 0 }} units</strong>
            </div>
            <div class="summary-row">
              <span>Images selected</span>
              <strong>{{ form.images.length }}</strong>
            </div>
          </section>
        </aside>

        <div class="actions">
          <button class="btn btn-primary" :disabled="form.processing" type="submit">
            {{ form.processing ? 'Creating...' : 'Create Product' }}
          </button>
          <Link class="btn btn-outline" href="/products">Cancel</Link>
        </div>
      </form>
    </div>
  </Layout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Layout from '@/Layouts/AppLayout.vue'

const form = useForm({
  name: '',
  description: '',
  price: '',
  quantity: 0,
  sku: '',
  category_id: '',
  images: [],
})

const imagePreviews = computed(() =>
  form.images.map((file) => URL.createObjectURL(file))
)

const handleFileSelect = (event) => {
  form.images = Array.from(event.target.files || [])
}

const submitForm = () => {
  form
    .transform((data) => ({
      ...data,
      category_id: data.category_id === '' ? null : data.category_id,
    }))
    .post('/products', {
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
    radial-gradient(circle at top right, rgba(229, 191, 142, 0.35), transparent 24%),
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
  grid-template-columns: minmax(0, 1.7fr) minmax(280px, 0.9fr);
  gap: 20px;
}

.main-card,
.side-card {
  display: flex;
  flex-direction: column;
  gap: 18px;
  padding: 24px;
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

.side-stack {
  display: flex;
  flex-direction: column;
  gap: 20px;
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

.preview-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
  gap: 12px;
}

.preview-grid img {
  width: 100%;
  height: 120px;
  object-fit: cover;
  border-radius: 16px;
  box-shadow: 0 14px 24px rgba(194, 116, 138, 0.12);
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
  display: flex;
  gap: 12px;
  grid-column: 1 / -1;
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
