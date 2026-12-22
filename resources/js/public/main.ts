import './public.css'

function bindCategoryFilter(
  containerSelector: string,
  buttonSelector: string,
  cardSelector: string,
  buttonDataKey: 'eventFilter' | 'blogFilter',
  cardDataKey: 'eventCategory' | 'blogCategory',
) {
  const container = document.querySelector<HTMLElement>(containerSelector)
  if (!container) return

  const filterButtons = Array.from(container.querySelectorAll<HTMLButtonElement>(buttonSelector))
  const cards = Array.from(container.querySelectorAll<HTMLElement>(cardSelector))

  filterButtons.forEach(button => {
    button.addEventListener('click', () => {
      const selected = button.dataset[buttonDataKey] ?? 'all'

      filterButtons.forEach(btn => {
        const isActive = btn === button
        btn.setAttribute('aria-selected', String(isActive))
        btn.classList.toggle('border-kjpa-ink/30', isActive)
        btn.classList.toggle('shadow-sm', isActive)
        btn.classList.toggle('text-kjpa-ink', isActive)
        btn.classList.toggle('border-kjpa-border', !isActive)
        btn.classList.toggle('text-kjpa-ink/80', !isActive)
      })

      cards.forEach(card => {
        const category = card.dataset[cardDataKey] ?? ''
        const visible = selected === 'all' || category === selected
        card.classList.toggle('hidden', !visible)
      })
    })
  })
}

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

  // Events & Blog filter tabs
  bindCategoryFilter('[data-events-container]', '[data-event-filter]', '[data-event-card]', 'eventFilter', 'eventCategory')
  bindCategoryFilter('[data-blog-container]', '[data-blog-filter]', '[data-blog-card]', 'blogFilter', 'blogCategory')

  // Back to previous screen button
  document.querySelectorAll<HTMLButtonElement>('[data-back-button]').forEach(button => {
    button.addEventListener('click', () => {
      if (window.history.length > 1) {
        window.history.back()
      } else {
        window.location.href = '/'
      }
    })
  })

  // Sermon audio player preview toggle
  const audioPreview = document.querySelector<HTMLElement>('[data-audio-preview]')
  if (audioPreview) {
    const playButton = audioPreview.querySelector<HTMLButtonElement>('[data-audio-toggle]')
    const bars = Array.from(audioPreview.querySelectorAll<HTMLElement>('[data-wave-bar]'))

    if (playButton && bars.length > 0) {
      let playing = false
      let progress = 8
      let timer: number | undefined

      const renderBars = () => {
        bars.forEach((bar, index) => {
          const active = index < progress
          bar.classList.toggle('bg-primary', active)
          bar.classList.toggle('bg-[#EBE4DF]', !active)
        })
      }

      playButton.addEventListener('click', () => {
        playing = !playing
        playButton.textContent = playing ? 'Pause audio' : 'Play audio'

        if (playing) {
          timer = window.setInterval(() => {
            progress = progress >= bars.length ? 1 : progress + 1
            renderBars()
          }, 350)
        } else if (timer !== undefined) {
          window.clearInterval(timer)
          timer = undefined
        }
      })
    }
  }
})
