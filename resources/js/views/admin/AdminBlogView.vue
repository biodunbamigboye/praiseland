<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { ArrowLeft, ArrowUpRight, Check, Eye, Plus, Trash2, Upload } from 'lucide-vue-next'
import AdminLayout from '@/components/admin/AdminLayout.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { api } from '@/lib/api'

interface BlogPost {
  id: number
  slug: string
  title: string
  category: string
  category_label: string
  excerpt: string | null
  body: string
  image: string
  read_time: string
  status: 'draft' | 'published'
  date_display: string
  public_url: string
}

const posts = ref<BlogPost[]>([])
const loading = ref(true)
const saving = ref(false)
const deleting = ref(false)
const error = ref('')

const viewMode = ref<'list' | 'editor' | 'draft_saved' | 'preview' | 'published'>('list')
const editingId = ref<number | null>(null)
const activePost = ref<BlogPost | null>(null)
const showPublishModal = ref(false)
const postToDelete = ref<BlogPost | null>(null)
const coverFile = ref<File | null>(null)
const coverPreviewUrl = ref<string | null>(null)

const form = ref({
  title: '',
  category: 'church-updates',
  excerpt: '',
  body: '',
})

const previewCategoryLabel = computed(() =>
  form.value.category === 'faith-reflections' ? 'FAITH & REFLECTIONS' : 'CHURCH UPDATES',
)

const previewImage = computed(() =>
  coverPreviewUrl.value ||
  activePost.value?.image ||
  (form.value.category === 'faith-reflections'
    ? '/images/public/prayer-hands.jpg'
    : '/images/public/open-bible.jpg'),
)

const previewBlocks = computed(() => {
  const blocks = form.value.body
    .trim()
    .split(/\n{2,}/)
    .map(b => b.trim())
    .filter(Boolean)

  return blocks.map(block => {
    if (block.startsWith('## ')) {
      const [firstLine, ...rest] = block.split('\n')
      return {
        heading: firstLine.replace(/^##\s+/, '').trim(),
        body: rest.join('\n').trim(),
      }
    }
    return { heading: '', body: block }
  })
})

async function loadPosts() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/blog')
    posts.value = response.data.data.posts
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to load blog posts.'
  } finally {
    loading.value = false
  }
}

function openCreate() {
  editingId.value = null
  activePost.value = null
  coverFile.value = null
  coverPreviewUrl.value = null
  error.value = ''
  form.value = {
    title: '',
    category: 'church-updates',
    excerpt: '',
    body: '',
  }
  viewMode.value = 'editor'
}

function openEdit(post: BlogPost) {
  editingId.value = post.id
  activePost.value = post
  coverFile.value = null
  coverPreviewUrl.value = null
  error.value = ''
  form.value = {
    title: post.title,
    category: post.category,
    excerpt: post.excerpt ?? '',
    body: post.body,
  }
  viewMode.value = 'editor'
}

function openPreviewFromList(post: BlogPost) {
  openEdit(post)
  viewMode.value = 'preview'
}

function onCoverSelected(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] ?? null
  if (file) {
    coverFile.value = file
    coverPreviewUrl.value = URL.createObjectURL(file)
  }
}

async function savePost(status: 'draft' | 'published') {
  saving.value = true
  error.value = ''
  try {
    const payload = new FormData()
    payload.append('title', form.value.title)
    payload.append('category', form.value.category)
    payload.append('excerpt', form.value.excerpt)
    payload.append('body', form.value.body)
    payload.append('status', status)
    if (coverFile.value) {
      payload.append('cover_image', coverFile.value)
    }

    const url = editingId.value ? `/admin/blog/${editingId.value}` : '/admin/blog'
    const response = await api.post(url, payload, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    const saved: BlogPost = response.data.data.post
    activePost.value = saved
    editingId.value = saved.id
    showPublishModal.value = false
    await loadPosts()
    viewMode.value = status === 'published' ? 'published' : 'draft_saved'
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to save blog post.'
    showPublishModal.value = false
  } finally {
    saving.value = false
  }
}

async function confirmDelete() {
  if (!postToDelete.value) return
  deleting.value = true
  error.value = ''
  try {
    await api.delete(`/admin/blog/${postToDelete.value.id}`)
    postToDelete.value = null
    await loadPosts()
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to delete blog post.'
  } finally {
    deleting.value = false
  }
}

onMounted(loadPosts)
</script>

<template>
  <AdminLayout>
    <div>
      <!-- LIST VIEW -->
      <template v-if="viewMode === 'list'">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / BLOG
        </p>
        <div class="mt-2.5 flex flex-wrap items-end justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
              Words for the week.
            </h1>
            <p class="mt-2.5 text-sm text-kjpa-muted">
              Draft &rarr; Preview &rarr; Publish church updates and reflections.
            </p>
          </div>
          <button
            type="button"
            class="inline-flex items-center gap-1.5 rounded-md bg-primary px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            @click="openCreate"
          >
            <Plus class="h-4 w-4" />
            <span>New post</span>
          </button>
        </div>

        <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {{ error }}
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">Journal posts</h2>

          <div v-if="loading" class="mt-6 space-y-4">
            <div v-for="n in 2" :key="n" class="h-16 animate-pulse rounded bg-kjpa-cream" />
          </div>

          <!-- Mobile stacked cards -->
          <div v-else class="mt-5">
            <div class="space-y-4 md:hidden">
              <article
                v-for="post in posts"
                :key="post.id"
                class="rounded-md border border-kjpa-border bg-kjpa-cream/40 p-4 space-y-3"
              >
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <p class="text-sm font-semibold text-kjpa-ink">{{ post.title }}</p>
                    <p class="mt-0.5 text-xs text-kjpa-muted">
                      {{ post.category_label }} &middot; {{ post.date_display }}
                    </p>
                  </div>
                  <span
                    :class="[
                      'inline-flex shrink-0 rounded px-2 py-0.5 text-[11px] font-semibold capitalize',
                      post.status === 'published'
                        ? 'bg-emerald-50 text-emerald-800'
                        : 'bg-[#EFE7E4] text-kjpa-burgundy-deep',
                    ]"
                  >
                    {{ post.status }}
                  </span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                  <button
                    type="button"
                    class="flex-1 rounded-md border border-kjpa-border bg-white px-3 py-2 text-xs font-semibold text-kjpa-ink"
                    @click="openEdit(post)"
                  >
                    Edit
                  </button>
                  <button
                    type="button"
                    class="inline-flex items-center gap-1 rounded-md border border-kjpa-border bg-white px-3 py-2 text-xs font-semibold text-kjpa-muted"
                    @click="openPreviewFromList(post)"
                  >
                    <Eye class="h-3.5 w-3.5" />
                    <span>Preview</span>
                  </button>
                  <button
                    type="button"
                    class="rounded-md border border-kjpa-border bg-white p-2 text-kjpa-muted hover:text-red-700"
                    :aria-label="`Delete ${post.title}`"
                    @click="postToDelete = post"
                  >
                    <Trash2 class="h-4 w-4" />
                  </button>
                </div>
              </article>
            </div>

            <!-- Desktop table -->
            <div class="hidden md:block">
              <table class="w-full text-left">
                <thead>
                  <tr class="border-b border-kjpa-border text-[10px] font-semibold uppercase tracking-[0.14em] text-kjpa-muted">
                    <th class="pb-3 font-semibold">Article</th>
                    <th class="pb-3 font-semibold">Category</th>
                    <th class="pb-3 font-semibold">Status</th>
                    <th class="pb-3 text-right font-semibold">Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-kjpa-border/80">
                  <tr v-for="post in posts" :key="post.id" class="align-middle">
                    <td class="py-4 pr-4">
                      <p class="text-sm font-semibold text-kjpa-ink">{{ post.title }}</p>
                      <p class="mt-0.5 text-xs text-kjpa-muted">
                        {{ post.date_display }} &middot; {{ post.read_time }}
                      </p>
                    </td>
                    <td class="py-4 pr-4 text-xs text-kjpa-muted">
                      {{ post.category_label }}
                    </td>
                    <td class="py-4 pr-4">
                      <span
                        :class="[
                          'inline-flex rounded px-2.5 py-1 text-xs font-semibold capitalize',
                          post.status === 'published'
                            ? 'bg-emerald-50 text-emerald-800'
                            : 'bg-[#EFE7E4] text-kjpa-burgundy-deep',
                        ]"
                      >
                        {{ post.status }}
                      </span>
                    </td>
                    <td class="py-4 text-right">
                      <div class="inline-flex items-center gap-2">
                        <button
                          type="button"
                          class="inline-flex items-center gap-1 rounded-md border border-kjpa-border bg-white px-3 py-2 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
                          @click="openPreviewFromList(post)"
                        >
                          <Eye class="h-3.5 w-3.5" />
                          <span>Preview</span>
                        </button>
                        <button
                          type="button"
                          class="rounded-md border border-kjpa-border bg-white px-3.5 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                          @click="openEdit(post)"
                        >
                          Edit
                        </button>
                        <button
                          type="button"
                          class="rounded-md border border-kjpa-border bg-white p-2 text-kjpa-muted transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-700"
                          :aria-label="`Delete ${post.title}`"
                          @click="postToDelete = post"
                        >
                          <Trash2 class="h-4 w-4" />
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>
      </template>

      <!-- POST EDITOR VIEW -->
      <template v-else-if="viewMode === 'editor'">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
          @click="viewMode = 'list'"
        >
          <ArrowLeft class="h-3.5 w-3.5" />
          <span>Back to blog</span>
        </button>

        <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / BLOG DRAFT
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Words for the week.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          Draft &rarr; Preview &rarr; Publish
        </p>

        <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {{ error }}
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">Post editor</h2>
          <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-kjpa-muted">
            STATUS / {{ activePost?.status?.toUpperCase() || 'DRAFT' }}
          </p>

          <form class="mt-6 space-y-5" @submit.prevent="savePost('draft')">
            <div class="grid gap-5 md:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Title *</label>
                <input
                  v-model="form.title"
                  type="text"
                  required
                  placeholder="Preparing for your first Sunday"
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                />
              </div>

              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Category *</label>
                <select
                  v-model="form.category"
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                >
                  <option value="church-updates">Church Updates</option>
                  <option value="faith-reflections">Faith &amp; Reflections</option>
                </select>
                <p class="mt-1.5 text-[11px] text-kjpa-muted">
                  Available categories: Church Updates &middot; Faith &amp; Reflections
                </p>
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Excerpt</label>
              <input
                v-model="form.excerpt"
                type="text"
                placeholder="A simple starting point for planning a visit."
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
              />
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Cover image &middot; optional</label>
              <div class="mt-2 flex flex-wrap items-center gap-3 rounded-md border border-kjpa-border bg-white px-3.5 py-2.5">
                <label class="inline-flex cursor-pointer items-center gap-2 rounded border border-kjpa-border bg-kjpa-cream px-3 py-1.5 text-xs font-semibold text-kjpa-ink hover:border-kjpa-ink/30">
                  <Upload class="h-3.5 w-3.5" />
                  <span>Choose cover image</span>
                  <input type="file" accept="image/*" class="hidden" @change="onCoverSelected" />
                </label>
                <span class="flex-1 text-sm text-kjpa-muted truncate">
                  {{ coverFile?.name || 'Default editorial photography' }}
                </span>
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Body *</label>
              <textarea
                v-model="form.body"
                rows="10"
                required
                placeholder="Write your opening paragraph, then use ## Section Heading for subheadings."
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm leading-relaxed text-kjpa-ink focus:border-primary focus:outline-none"
              />
              <p class="mt-1.5 text-[11px] text-kjpa-muted">
                Tip: Start a line with <code>## </code> to create a section subheading.
              </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
              <button
                type="submit"
                :disabled="saving"
                class="inline-flex items-center justify-center rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
              >
                {{ saving ? 'Saving...' : 'Save blog draft' }}
              </button>
              <button
                type="button"
                class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                @click="viewMode = 'preview'"
              >
                Preview post
              </button>
            </div>
          </form>
        </section>
      </template>

      <!-- DRAFT SAVED -->
      <template v-else-if="viewMode === 'draft_saved' && activePost">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
          @click="viewMode = 'list'"
        >
          <ArrowLeft class="h-3.5 w-3.5" />
          <span>Back to blog</span>
        </button>

        <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / BLOG DRAFT SAVED
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Your draft is saved.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          Saved as a draft &middot; Not visible to the public.
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-7">
          <p class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-700">
            <Check class="h-3.5 w-3.5" />
            <span>DRAFT SAVED</span>
          </p>
          <h2 class="mt-3 text-xl font-bold text-kjpa-ink">{{ activePost.title }}</h2>
          <p class="mt-1.5 text-xs text-kjpa-muted">
            {{ activePost.category_label }} &middot; Draft
          </p>
          <p class="mt-3 text-xs text-kjpa-muted">
            Saved with title, excerpt and body. Review the public preview before publishing.
          </p>

          <div class="mt-6 flex flex-wrap items-center gap-3">
            <button
              type="button"
              class="rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
              @click="viewMode = 'preview'"
            >
              Preview post
            </button>
            <button
              type="button"
              class="rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              @click="viewMode = 'editor'"
            >
              Continue editing
            </button>
          </div>
        </section>
      </template>

      <!-- ADMIN PREVIEW -->
      <template v-else-if="viewMode === 'preview'">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
          @click="viewMode = 'editor'"
        >
          <ArrowLeft class="h-3.5 w-3.5" />
          <span>Back to editor</span>
        </button>

        <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / BLOG PREVIEW
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Preview before you publish.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          Only an administrator can see this draft preview.
        </p>

        <article class="mt-8 rounded-lg border border-kjpa-border bg-white p-7 md:p-9">
          <h2 class="text-3xl font-bold tracking-tight text-kjpa-ink">
            {{ form.title || 'Untitled post' }}
          </h2>
          <p class="mt-2.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-primary">
            {{ previewCategoryLabel }} &middot; {{ activePost?.date_display || 'DRAFT PREVIEW' }}
          </p>

          <div class="mt-6 overflow-hidden rounded-[4px] bg-kjpa-espresso/10">
            <img :src="previewImage" :alt="form.title" class="aspect-[16/9] w-full object-cover" />
          </div>

          <div class="mt-7 space-y-5 text-sm leading-relaxed text-kjpa-ink/90">
            <div v-for="(block, idx) in previewBlocks" :key="idx">
              <h3 v-if="block.heading" class="text-lg font-bold text-kjpa-ink">
                {{ block.heading }}
              </h3>
              <p v-if="block.body" :class="block.heading ? 'mt-2 text-kjpa-muted' : ''">
                {{ block.body }}
              </p>
            </div>
          </div>

          <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-kjpa-border pt-6">
            <button
              type="button"
              :disabled="saving || !form.title.trim() || !form.body.trim()"
              class="rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
              @click="showPublishModal = true"
            >
              Publish post
            </button>
            <button
              type="button"
              class="rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              @click="viewMode = 'editor'"
            >
              Continue editing
            </button>
          </div>
        </article>
      </template>

      <!-- PUBLISHED -->
      <template v-else-if="viewMode === 'published' && activePost">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
          @click="viewMode = 'list'"
        >
          <ArrowLeft class="h-3.5 w-3.5" />
          <span>Back to blog</span>
        </button>

        <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / BLOG PUBLISHED
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Your post is published.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          This article is now live on the public journal.
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-7">
          <p class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-700">
            <Check class="h-3.5 w-3.5" />
            <span>PUBLISHED</span>
          </p>
          <h2 class="mt-3 text-xl font-bold text-kjpa-ink">{{ activePost.title }}</h2>
          <p class="mt-1.5 text-xs text-kjpa-muted">
            {{ activePost.category_label }} &middot; Published
          </p>
          <p class="mt-3 text-xs text-kjpa-muted">
            The article is available from the public journal. You can return to the editor to make changes.
          </p>

          <div class="mt-6 flex flex-wrap items-center gap-3">
            <a
              :href="activePost.public_url"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1.5 rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            >
              <span>View published article</span>
              <ArrowUpRight class="h-3.5 w-3.5" />
            </a>
            <button
              type="button"
              class="rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              @click="viewMode = 'editor'"
            >
              Continue editing
            </button>
          </div>
        </section>
      </template>

      <ConfirmModal
        :open="showPublishModal"
        eyebrow="ADMIN / PUBLISH ARTICLE"
        title="Publish this article to the public blog?"
        :description="`“${form.title || 'This article'}” will be published immediately to the KJPA journal.`"
        confirm-label="Publish post"
        variant="primary"
        :loading="saving"
        @cancel="showPublishModal = false"
        @confirm="savePost('published')"
      />

      <ConfirmModal
        :open="postToDelete !== null"
        eyebrow="ADMIN / DELETE POST"
        title="Delete this blog post?"
        :description="`Are you sure you want to delete “${postToDelete?.title || ''}”? This action cannot be undone.`"
        confirm-label="Delete post"
        variant="destructive"
        :loading="deleting"
        @cancel="postToDelete = null"
        @confirm="confirmDelete"
      />
    </div>
  </AdminLayout>
</template>
