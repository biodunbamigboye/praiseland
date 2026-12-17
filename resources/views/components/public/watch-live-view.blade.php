@props(['sections'])
@php($church = $sections['church'])
<section class="bg-kjpa-espresso py-20 text-white">
    <div class="mx-auto max-w-4xl px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/60">Online Worship</p>
        <h1 class="mt-3 font-serif text-4xl font-bold sm:text-5xl">Watch Live.</h1>
        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/75">
            Join {{ $church['full_name'] }} live online every {{ $church['service_time'] }}.
        </p>
    </div>
</section>
