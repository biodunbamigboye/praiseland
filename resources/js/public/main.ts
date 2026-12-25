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

  // Prevent double-submission on public forms
  document.querySelectorAll<HTMLFormElement>('form[data-submit-lock]').forEach(form => {
    const submitButton = form.querySelector<HTMLButtonElement>('[data-submit-button]')
    if (!submitButton) return

    const originalLabel = submitButton.textContent?.trim() || 'Submit'
    const loadingLabel = submitButton.dataset.loadingLabel || 'Sending...'

    form.addEventListener('submit', event => {
      if (submitButton.disabled) {
        event.preventDefault()
        return
      }
      submitButton.disabled = true
      submitButton.setAttribute('aria-busy', 'true')
      submitButton.textContent = loadingLabel
    })

    window.addEventListener('pageshow', () => {
      submitButton.disabled = false
      submitButton.removeAttribute('aria-busy')
      submitButton.textContent = originalLabel
    })
  })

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

  // Sermon audio player (real HTML5 audio when audio_src is present, else preview)
  const audioPreview = document.querySelector<HTMLElement>('[data-audio-preview]')
  if (audioPreview) {
    const playButton = audioPreview.querySelector<HTMLButtonElement>('[data-audio-toggle]')
    const timeLabel = audioPreview.querySelector<HTMLElement>('[data-audio-time]')
    const audioEl = audioPreview.querySelector<HTMLAudioElement>('[data-audio-element]')
    const bars = Array.from(audioPreview.querySelectorAll<HTMLElement>('[data-wave-bar]'))

    const formatSeconds = (sec: number) => {
      if (!Number.isFinite(sec) || sec < 0) return '00:00'
      const m = Math.floor(sec / 60)
      const s = Math.floor(sec % 60)
      return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`
    }

    const renderBars = (activeCount: number) => {
      bars.forEach((bar, index) => {
        const active = index < activeCount
        bar.classList.toggle('bg-primary', active)
        bar.classList.toggle('bg-[#EBE4DF]', !active)
      })
    }

    if (playButton && bars.length > 0 && audioEl) {
      audioEl.addEventListener('loadedmetadata', () => {
        if (timeLabel) {
          timeLabel.textContent = `00:00 / ${formatSeconds(audioEl.duration)}`
        }
      })

      audioEl.addEventListener('timeupdate', () => {
        if (timeLabel && audioEl.duration) {
          timeLabel.textContent = `${formatSeconds(audioEl.currentTime)} / ${formatSeconds(audioEl.duration)}`
          const activeCount = Math.round((audioEl.currentTime / audioEl.duration) * bars.length)
          renderBars(activeCount)
        }
      })

      audioEl.addEventListener('ended', () => {
        playButton.textContent = 'Play audio'
      })

      bars.forEach((bar, index) => {
        bar.classList.add('cursor-pointer')
        bar.addEventListener('click', () => {
          if (audioEl.duration) {
            audioEl.currentTime = ((index + 1) / bars.length) * audioEl.duration
          }
        })
      })

      playButton.addEventListener('click', () => {
        if (audioEl.paused) {
          void audioEl.play()
          playButton.textContent = 'Pause audio'
        } else {
          audioEl.pause()
          playButton.textContent = 'Play audio'
        }
      })
    } else if (playButton && bars.length > 0) {
      let playing = false
      let progress = 8
      let timer: number | undefined

      playButton.addEventListener('click', () => {
        playing = !playing
        playButton.textContent = playing ? 'Pause audio' : 'Play audio'

        if (playing) {
          timer = window.setInterval(() => {
            progress = progress >= bars.length ? 1 : progress + 1
            renderBars(progress)
          }, 350)
        } else if (timer !== undefined) {
          window.clearInterval(timer)
          timer = undefined
        }
      })
    }
  }
})
