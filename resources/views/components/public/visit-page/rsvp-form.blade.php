@props(['sections'])
<section id="plan-form" class="bg-kjpa-cream pb-20">
    <div class="container">
        <div class="rounded-lg border border-kjpa-border bg-white p-7 md:p-8">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                LET US WELCOME YOU
            </p>
            <h2 class="mt-2 font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                Let us know you're coming.
            </h2>
            <p class="mt-2 max-w-2xl text-sm text-kjpa-muted">
                Optional: share your name and the Sunday you plan to visit so our welcome team can greet you.
            </p>

            @if (session('visit_submitted'))
                <div class="mt-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('visit_submitted') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/visit" data-submit-lock class="mt-6 space-y-5">
                @csrf
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="visit_name" class="block text-xs font-semibold text-kjpa-ink">Full name *</label>
                        <input
                            id="visit_name"
                            name="name"
                            type="text"
                            required
                            value="{{ old('name') }}"
                            placeholder="Your full name"
                            class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="visit_phone" class="block text-xs font-semibold text-kjpa-ink">Phone or WhatsApp</label>
                        <input
                            id="visit_phone"
                            name="phone"
                            type="text"
                            value="{{ old('phone') }}"
                            placeholder="+234..."
                            class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="visit_email" class="block text-xs font-semibold text-kjpa-ink">Email (optional)</label>
                        <input
                            id="visit_email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                        >
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="visit_date" class="block text-xs font-semibold text-kjpa-ink">Planned Sunday</label>
                            <input
                                id="visit_date"
                                name="planned_date"
                                type="date"
                                value="{{ old('planned_date') }}"
                                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                            >
                        </div>
                        <div>
                            <label for="visit_guests" class="block text-xs font-semibold text-kjpa-ink">Guests</label>
                            <input
                                id="visit_guests"
                                name="guests_count"
                                type="number"
                                min="1"
                                max="20"
                                value="{{ old('guests_count', 1) }}"
                                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                            >
                        </div>
                    </div>
                </div>

                <div>
                    <label for="visit_notes" class="block text-xs font-semibold text-kjpa-ink">Questions or accessibility notes (optional)</label>
                    <textarea
                        id="visit_notes"
                        name="notes"
                        rows="2"
                        placeholder="Let us know if you need directions, parking info, or anything else."
                        class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                    >{{ old('notes') }}</textarea>
                </div>

                <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-kjpa-ink">
                    <input
                        type="checkbox"
                        name="bringing_children"
                        value="1"
                        @checked(old('bringing_children'))
                        class="h-4 w-4 rounded border-kjpa-border accent-primary"
                    >
                    <span>I'm coming with children</span>
                </label>

                <div>
                    <button
                        type="submit"
                        data-submit-button
                        data-loading-label="Sending..."
                        class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Confirm my visit
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
