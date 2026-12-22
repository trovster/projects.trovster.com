import './popovers.js'

const storageKey = 'project-theme'
const root = document.documentElement
const projectThemeConfig = window.ProjectThemes || {}
const themes = projectThemeConfig.themes || {}
const fallback = projectThemeConfig.defaultTheme || Object.keys(themes)[0]

const drawerOpenClass = 'project-theme-switcher-drawer--open'
const switcherOpenClass = 'project-theme-switcher--open'

const switcher = document.querySelector('[data-project-theme-switcher]')
const toggle = document.querySelector('[data-project-theme-toggle]')
const drawer = document.getElementById('project-theme-drawer')
const current = document.querySelector('[data-project-theme-current]')
const options = drawer ? drawer.querySelectorAll('[data-project-theme-option]') : []
const closeButtons = document.querySelectorAll('[data-project-theme-close]')
const themeColor = document.querySelector('meta[name="theme-color"]')
const colorScheme = document.querySelector('meta[name="color-scheme"]')

const isTheme = theme => Object.prototype.hasOwnProperty.call(themes, theme)

const storedTheme = () => {
  try {
    return localStorage.getItem(storageKey)
  } catch (error) {
    return null
  }
}

const storeTheme = theme => {
  try {
    localStorage.setItem(storageKey, theme)
  } catch (error) {}
}

const selectedTheme = theme => isTheme(theme) ? theme : fallback

const setDrawer = isOpen => {
  if (!toggle || !drawer || !switcher) {
    return
  }

  toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false')
  switcher.classList.toggle(switcherOpenClass, isOpen)
  drawer.classList.toggle(drawerOpenClass, isOpen)
  drawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true')

  if (isOpen) {
    drawer.removeAttribute('inert')

    return
  }

  drawer.setAttribute('inert', '')
}

const closeDrawer = () => setDrawer(false)

const applyTheme = (theme, persist = true) => {
  const activeTheme = selectedTheme(theme)
  const themeConfig = themes[activeTheme]

  if (!themeConfig) {
    return
  }

  root.dataset.projectTheme = activeTheme

  if (current) {
    current.textContent = themeConfig.label
  }

  if (themeColor) {
    themeColor.setAttribute('content', themeConfig.themeColor)
  }

  if (colorScheme) {
    colorScheme.setAttribute('content', themeConfig.colorScheme === 'dark' ? 'dark light' : 'light dark')
  }

  options.forEach(option => {
    option.setAttribute('aria-pressed', option.dataset.projectThemeOption === activeTheme ? 'true' : 'false')
  })

  if (persist) {
    storeTheme(activeTheme)
  }

  root.dispatchEvent(new CustomEvent('projectThemeChanged', {
    bubbles: true,
    detail: {
      theme: activeTheme,
      colorScheme: themeConfig.colorScheme
    }
  }))
}

// Wipe the new theme across the page; the CSS lives in subdomain/projects.css.
const wipeTheme = update => {
  if (!document.startViewTransition || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    update()

    return
  }

  const html = document.documentElement
  const { body } = document
  const from = getComputedStyle(html).colorScheme
  const meta = document.querySelector('meta[name="color-scheme"]')
  const fromMeta = meta?.getAttribute('content')
  let toMeta = fromMeta

  html.classList.add('theme-transition')
  document.startViewTransition(() => {
    update()

    // The scrollbar is outside the snapshot (and follows the meta tag), so hold it on the old scheme until the wipe ends.
    body.style.colorScheme = getComputedStyle(html).colorScheme
    html.style.colorScheme = from
    toMeta = meta?.getAttribute('content')
    meta?.setAttribute('content', fromMeta)
  }).finished.finally(() => {
    meta?.setAttribute('content', toMeta)
    html.classList.remove('theme-transition')
    html.style.removeProperty('color-scheme')
    body.style.removeProperty('color-scheme')
  })
}

applyTheme(storedTheme(), false)

if (toggle && drawer) {
  toggle.addEventListener('click', () => {
    setDrawer(toggle.getAttribute('aria-expanded') !== 'true')
  })
}

closeButtons.forEach(button => {
  button.addEventListener('click', () => {
    closeDrawer()

    if (toggle) {
      toggle.focus()
    }
  })
})

options.forEach(option => {
  option.addEventListener('click', () => {
    wipeTheme(() => applyTheme(option.dataset.projectThemeOption))
    // closeDrawer()

    if (toggle) {
      toggle.focus()
    }
  })
})

document.addEventListener('keydown', event => {
  if (event.key === 'Escape') {
    closeDrawer()
  }
})

document.addEventListener('click', event => {
  if (
    !switcher ||
    !drawer ||
    !(event.target instanceof HTMLElement) ||
    switcher.contains(event.target) ||
    drawer.contains(event.target)
  ) {
    return
  }

  closeDrawer()
})
