<template>
  <div id="appShell" class="app-shell">
    <aside class="sidebar">
      <div class="sb-logo">
        <div class="brand">Glamour</div>
        <div class="sub">Cosmetics & Beauty</div>
      </div>

      <div class="sb-user">
        <div class="avatar">{{ userInitial }}</div>
        <div>
          <div class="user-name">{{ userName }}</div>
          <span class="user-role">{{ userRole }}</span>
        </div>
      </div>

      <nav class="nav">
        <div class="nav-section">Overview</div>
        <Link :class="navClass('dashboard')" href="/dashboard">
          <span class="nav-icon">&#9670;</span>Dashboard
        </Link>

        <div class="nav-section">Catalog</div>
        <Link :class="navClass('products.*')" href="/products">
          <span class="nav-icon">&#9703;</span>Products
        </Link>

        <div class="nav-section">Sales</div>
        <Link :class="navClass('orders.*')" href="/orders">
          <span class="nav-icon">&#9672;</span>Orders
        </Link>

        <div class="nav-section">Finance</div>
        <Link :class="navClass('soa.*')" href="/soa">
          <span class="nav-icon">&#9671;</span>SOA
        </Link>
        <Link :class="navClass('reporting.*')" href="/reporting">
          <span class="nav-icon">&#9689;</span>Reporting
        </Link>

        <div class="nav-section">Users</div>
        <Link :class="navClass('users.*')" href="/users">
          <span class="nav-icon">&#9673;</span>Users
        </Link>

        <div class="nav-section">Tools</div>
        <Link :class="navClass('email.*')" href="/email">
          <span class="nav-icon">&#9993;</span>Email
        </Link>
      </nav>

      <div class="sb-footer">
        <button class="logout-btn" type="button" @click="logout">
          Sign Out
        </button>
      </div>
    </aside>

    <div class="main">
      <header class="topbar">
        <div class="topbar-title">{{ pageTitle }}</div>
        <div class="topbar-actions">
          <slot name="actions" />
        </div>
      </header>

      <main class="content">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()

const user = computed(() => page.props.auth?.user ?? null)
const userName = computed(() => user.value?.name ?? 'Guest User')
const userInitial = computed(() => userName.value.charAt(0).toUpperCase())
const userRole = computed(() => {
  const roles = user.value?.roles
  return roles?.length ? roles[0] : 'Admin'
})

const pageTitle = computed(() => page.props.title ?? 'Glamour Admin')

const navClass = (pattern) => {
  const currentName = page.props.ziggy?.route?.name ?? page.component
  const normalized = pattern.replace('.*', '')

  return ['nav-item', currentName?.includes(normalized) ? 'active' : '']
}

const logout = () => {
  window.location.href = '/'
}
</script>

<style scoped>
:global(:root) {
  --rose: #c2748a;
  --rose-light: #f4dde4;
  --rose-dark: #8a3f55;
  --cream: #fdf6f0;
  --gold: #c9a84c;
  --white: #ffffff;
  --charcoal: #2c2c2c;
  --muted: #7a6f6a;
  --surface: #faf8f6;
  --border: rgba(194, 116, 138, 0.18);
  --shadow: 0 2px 20px rgba(194, 116, 138, 0.1);
}

.app-shell {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 230px;
  flex-shrink: 0;
  background: var(--white);
  border-right: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  position: sticky;
  top: 0;
}

.sb-logo {
  padding: 22px 20px 16px;
  border-bottom: 1px solid var(--border);
}

.brand {
  font-family: 'Cormorant Garamond', serif;
  font-size: 24px;
  color: var(--rose-dark);
}

.sub {
  font-size: 9px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--muted);
  margin-top: 2px;
}

.sb-user {
  padding: 14px 20px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 10px;
}

.avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: var(--rose);
  color: var(--white);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  font-weight: 600;
}

.user-name {
  font-size: 13px;
  font-weight: 500;
}

.user-role {
  font-size: 10px;
  padding: 2px 8px;
  background: var(--rose-light);
  color: var(--rose-dark);
  border-radius: 20px;
  display: inline-block;
  margin-top: 2px;
  font-weight: 500;
}

.nav {
  flex: 1;
  padding: 12px 8px;
  overflow-y: auto;
}

.nav-section {
  font-size: 9px;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--muted);
  padding: 7px 10px 4px;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 10px;
  border-radius: 8px;
  font-size: 13px;
  color: var(--charcoal);
  background: none;
  width: 100%;
  text-align: left;
  transition: all 0.15s;
  margin-bottom: 1px;
  text-decoration: none;
}

.nav-item:hover {
  background: var(--rose-light);
  color: var(--rose-dark);
}

.nav-item.active {
  background: var(--rose);
  color: var(--white);
}

.nav-icon {
  width: 17px;
  text-align: center;
  font-size: 14px;
}

.sb-footer {
  padding: 14px 20px;
  border-top: 1px solid var(--border);
}

.logout-btn {
  width: 100%;
  padding: 8px;
  border: 1px solid var(--border);
  border-radius: 8px;
  background: none;
  color: var(--muted);
  font-size: 12px;
  cursor: pointer;
  transition: all 0.15s;
  font-family: 'DM Sans', sans-serif;
}

.logout-btn:hover {
  border-color: var(--rose);
  color: var(--rose-dark);
  background: var(--rose-light);
}

.main {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
}

.topbar {
  background: var(--white);
  border-bottom: 1px solid var(--border);
  padding: 14px 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 20;
}

.topbar-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 22px;
}

.topbar-actions {
  display: flex;
  gap: 8px;
}

.content {
  padding: 28px;
  flex: 1;
}

@media (max-width: 900px) {
  .app-shell {
    flex-direction: column;
  }

  .sidebar {
    width: 100%;
    position: static;
    min-height: auto;
  }
}
</style>
