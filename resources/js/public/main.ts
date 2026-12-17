import './public.css'

// Keep public website scripts lightweight and free of SPA framework imports.
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector<HTMLButtonElement>('[data-mobile-nav-toggle]')
  const menu = document.querySelector<HTMLElement>('[data-mobile-nav-menu]')

  if (toggle && menu) {
    toggle.addEventListener('click', () => {
      const isHidden = menu.classList.toggle('hidden')
      toggle.setAttribute('aria-expanded', String(!isHidden))
    })
  }
})
